<?php

declare(strict_types=1);

/*
 * Generates src/Generated from SolidPing's openapi.yaml (dev tool, never loaded at runtime).
 *
 * Usage: php tools/generate.php openapi.yaml src/Generated [vX.Y.Z]
 *
 * It writes the models of the schemas the SDK resources use, the operation table and the PHPDoc
 * array shapes. The output is deterministic: a regeneration without API change is an empty diff.
 */

use Symfony\Component\Yaml\Yaml;

require __DIR__ . '/../vendor/autoload.php';

/** Operations the hand-written resources use. */
const OPERATIONS = [
    'acknowledgeIncident',
    'createChannel',
    'createCheck',
    'createMaintenanceWindow',
    'createStatusPage',
    'deleteChannel',
    'deleteCheck',
    'deleteMaintenanceWindow',
    'deleteStatusPage',
    'getChannel',
    'getCheck',
    'getIncident',
    'getMaintenanceWindow',
    'getStatusPage',
    'listChannels',
    'listChecks',
    'listIncidents',
    'listMaintenanceWindows',
    'listStatusPages',
    'resolveIncident',
    'runCheckNow',
    'snoozeIncident',
    'unacknowledgeIncident',
    'unsnoozeIncident',
    'updateChannel',
    'updateCheck',
    'updateMaintenanceWindow',
    'updateStatusPage',
];

/** A property type, as the generator needs it to emit declarations, hydration and shapes. */
final readonly class Ty
{
    /**
     * @param 'scalar'|'model'|'list'|'map'|'free' $kind
     * @param list<string> $scalars PHP scalar types of a `scalar` kind (`mixed` when untyped)
     */
    public function __construct(
        public string $kind,
        public array $scalars = [],
        public string $class = '',
        public ?Ty $inner = null,
    ) {}

    public function isMixed(): bool
    {
        return $this->kind === 'scalar' && $this->scalars === ['mixed'];
    }

    public function native(): string
    {
        return match ($this->kind) {
            'scalar' => $this->isMixed() ? 'mixed' : $this->nativeScalar(),
            'model' => '?' . $this->class,
            default => '?array',
        };
    }

    private function nativeScalar(): string
    {
        return count($this->scalars) === 1 ? '?' . $this->scalars[0] : implode('|', $this->scalars) . '|null';
    }

    public function doc(): string
    {
        return match ($this->kind) {
            'scalar' => implode('|', $this->scalars),
            'model' => $this->class,
            'list' => 'list<' . ($this->inner?->doc() ?? 'mixed') . '>',
            'map' => 'array<string, ' . ($this->inner?->doc() ?? 'mixed') . '>',
            default => 'array<mixed>',
        };
    }

    /** Type as written in a request shape: nested models are plain arrays there. */
    public function shape(): string
    {
        return match ($this->kind) {
            'model', 'free' => 'array<mixed>',
            'list' => 'list<' . ($this->inner?->shape() ?? 'mixed') . '>',
            'map' => 'array<string, ' . ($this->inner?->shape() ?? 'mixed') . '>',
            default => implode('|', $this->scalars),
        };
    }
}

/** Reads the OpenAPI document and writes the generated files. */
final class SdkGenerator
{
    /** @var array<string, mixed> */
    private array $doc;

    /** @var array<string, mixed> */
    private array $schemas;

    /** @var array<string, bool> */
    private array $used = [];

    public function __construct(
        string $specFile,
        private readonly string $outDir,
    ) {
        $this->doc = self::arr(Yaml::parseFile($specFile));
        $this->schemas = self::arr(self::arr($this->doc['components'] ?? null)['schemas'] ?? null);
    }

    public function run(): void
    {
        $operations = $this->collectOperations();

        ksort($this->used);

        $this->clean();
        foreach (array_keys($this->used) as $name) {
            if ($this->isModel($name)) {
                $this->write('Model/' . $name . '.php', $this->renderModel($name));
            }
        }
        $this->write('Operations.php', $this->renderOperations($operations));
        $this->write('Shapes.php', $this->renderShapes($operations));
    }

    /**
     * @return array<string, array{method: string, path: string, pathParams: list<string>, queryParams: list<array{name: string, ty: Ty, description: string}>, request: ?string, response: ?string, item: ?string, paginated: bool, body: ?string}>
     */
    private function collectOperations(): array
    {
        $found = [];
        foreach (self::arr($this->doc['paths'] ?? null) as $path => $item) {
            foreach (self::arr($item) as $method => $op) {
                if ($method === 'parameters') {
                    continue;
                }
                $op = self::arr($op);
                $id = self::str($op['operationId'] ?? null);
                if (!in_array($id, OPERATIONS, true)) {
                    continue;
                }
                $found[$id] = $this->describeOperation((string) $path, strtoupper((string) $method), $op);
            }
        }
        ksort($found);
        $missing = array_diff(OPERATIONS, array_keys($found));
        if ($missing !== []) {
            fwrite(STDERR, 'operations missing from the OpenAPI document: ' . implode(', ', $missing) . "\n");
            exit(1);
        }

        return $found;
    }

    /**
     * @param array<string, mixed> $op
     *
     * @return array{method: string, path: string, pathParams: list<string>, queryParams: list<array{name: string, ty: Ty, description: string}>, request: ?string, response: ?string, item: ?string, paginated: bool, body: ?string}
     */
    private function describeOperation(string $path, string $method, array $op): array
    {
        preg_match_all('/\{([^}]+)\}/', $path, $m);
        $pathParams = array_values(array_filter($m[1], static fn(string $p): bool => $p !== 'org'));

        $queryParams = [];
        foreach (self::arr($op['parameters'] ?? null) as $param) {
            $param = $this->resolveParam(self::arr($param));
            if (($param['in'] ?? '') !== 'query') {
                continue;
            }
            $queryParams[] = [
                'name' => self::str($param['name'] ?? null),
                'ty' => $this->typeOf(self::arr($param['schema'] ?? null)),
                'description' => self::str($param['description'] ?? null),
            ];
        }
        usort($queryParams, static fn(array $a, array $b): int => strcmp($a['name'], $b['name']));

        $request = $this->bodyRef($op['requestBody'] ?? null);
        $response = null;
        foreach (self::arr($op['responses'] ?? null) as $status => $resp) {
            if (str_starts_with((string) $status, '2')) {
                $response ??= $this->bodyRef($resp);
            }
        }

        $item = null;
        $paginated = false;
        if ($response !== null) {
            $flat = $this->flatten($response);
            $data = self::arr($flat['properties']['data'] ?? null);
            if (($data['type'] ?? null) === 'array' && isset(self::arr($data['items'] ?? null)['$ref'])) {
                $item = basename(self::str(self::arr($data['items'])['$ref']));
                $this->need($item);
            }
            $paginated = isset($flat['properties']['pagination']);
        }
        if ($request !== null) {
            $this->need($request);
        }
        if ($response !== null) {
            $this->need($response);
        }

        return [
            'method' => $method,
            'path' => $path,
            'pathParams' => $pathParams,
            'queryParams' => $queryParams,
            'request' => $request,
            'response' => $response,
            'item' => $item,
            'paginated' => $paginated,
            'body' => $request,
        ];
    }

    /**
     * @param array<string, mixed> $param
     *
     * @return array<string, mixed>
     */
    private function resolveParam(array $param): array
    {
        if (isset($param['$ref'])) {
            $name = basename(self::str($param['$ref']));

            return self::arr(self::arr(self::arr($this->doc['components'] ?? null)['parameters'] ?? null)[$name] ?? null);
        }

        return $param;
    }

    private function bodyRef(mixed $holder): ?string
    {
        $content = self::arr(self::arr($holder)['content'] ?? null);
        $schema = self::arr(self::arr($content['application/json'] ?? null)['schema'] ?? null);
        if (!isset($schema['$ref'])) {
            return null;
        }

        return basename(self::str($schema['$ref']));
    }

    /** Marks a schema and everything it references as used. */
    private function need(string $name): void
    {
        if (isset($this->used[$name])) {
            return;
        }
        $this->used[$name] = false;
        $this->needRefs($this->schemas[$name] ?? null);
    }

    private function needRefs(mixed $node): void
    {
        if (!is_array($node)) {
            return;
        }
        foreach ($node as $key => $value) {
            if ($key === '$ref' && is_string($value)) {
                $this->need(basename($value));
            } else {
                $this->needRefs($value);
            }
        }
    }

    /**
     * Merges `allOf` parts into one property map.
     *
     * @return array{properties: array<string, mixed>, required: list<string>}
     */
    private function flatten(string $name): array
    {
        return $this->flattenSchema(self::arr($this->schemas[$name] ?? null));
    }

    /**
     * @param array<string, mixed> $schema
     *
     * @return array{properties: array<string, mixed>, required: list<string>}
     */
    private function flattenSchema(array $schema): array
    {
        $properties = [];
        $required = [];
        foreach (self::arr($schema['allOf'] ?? null) as $part) {
            $part = self::arr($part);
            $sub = isset($part['$ref']) ? $this->flatten(basename(self::str($part['$ref']))) : $this->flattenSchema($part);
            $properties = array_merge($properties, $sub['properties']);
            $required = array_merge($required, $sub['required']);
        }
        $properties = array_merge($properties, self::arr($schema['properties'] ?? null));
        foreach (self::arr($schema['required'] ?? null) as $r) {
            $required[] = self::str($r);
        }

        return ['properties' => $properties, 'required' => array_values(array_unique($required))];
    }

    private function isModel(string $name): bool
    {
        return $this->flatten($name)['properties'] !== [];
    }

    /**
     * @param array<string, mixed> $schema
     */
    private function typeOf(array $schema): Ty
    {
        if (isset($schema['$ref'])) {
            $name = basename(self::str($schema['$ref']));
            if ($this->isModel($name)) {
                return new Ty('model', class: $name);
            }

            return $this->typeOf(self::arr($this->schemas[$name] ?? null));
        }
        $allOf = self::arr($schema['allOf'] ?? null);
        if (count($allOf) === 1) {
            return $this->typeOf(self::arr(reset($allOf)));
        }
        if ($allOf !== []) {
            return new Ty('free');
        }
        $oneOf = self::arr($schema['oneOf'] ?? null);
        if ($oneOf !== []) {
            $scalars = [];
            foreach ($oneOf as $branch) {
                $t = $this->typeOf(self::arr($branch));
                if ($t->kind !== 'scalar') {
                    return new Ty('scalar', ['mixed']);
                }
                $scalars = array_merge($scalars, $t->scalars);
            }

            return new Ty('scalar', array_values(array_unique($scalars)));
        }

        return match (self::str($schema['type'] ?? null)) {
            'string' => new Ty('scalar', ['string']),
            'integer' => new Ty('scalar', ['int']),
            'number' => new Ty('scalar', ['int', 'float']),
            'boolean' => new Ty('scalar', ['bool']),
            'array' => $this->listType($schema),
            'object' => $this->objectType($schema),
            default => new Ty('scalar', ['mixed']),
        };
    }

    /**
     * @param array<string, mixed> $schema
     */
    private function listType(array $schema): Ty
    {
        return $this->container('list', $this->typeOf(self::arr($schema['items'] ?? null)));
    }

    /**
     * @param array<string, mixed> $schema
     */
    private function objectType(array $schema): Ty
    {
        $additional = $schema['additionalProperties'] ?? null;
        if (is_array($additional) && $additional !== []) {
            return $this->container('map', $this->typeOf(self::arr($additional)));
        }

        return new Ty('free');
    }

    /**
     * Lists and maps hold scalars, models or free objects: anything deeper is a free array.
     *
     * @param 'list'|'map' $kind
     */
    private function container(string $kind, Ty $inner): Ty
    {
        if ($inner->kind === 'list' || $inner->kind === 'map') {
            return new Ty('free');
        }

        return new Ty($kind, inner: $inner);
    }

    private function renderModel(string $name): string
    {
        $flat = $this->flatten($name);
        $properties = $flat['properties'];
        ksort($properties);
        $title = self::str(self::arr($this->schemas[$name] ?? null)['description'] ?? null);

        $consts = [];
        $decls = [];
        $hydrate = [];
        $dump = [];
        foreach ($properties as $prop => $schema) {
            $schema = self::arr($schema);
            $ty = $this->typeOf($schema);
            $description = self::str($schema['description'] ?? null);
            $enum = self::enumValues($schema);
            if ($enum !== []) {
                $description .= ($description === '' ? '' : ' ') . 'Known values: ' . implode(', ', $enum) . '.';
                foreach ($enum as $value) {
                    $const = self::constName((string) $prop, $value);
                    $consts[$const] = "    public const string {$const} = " . var_export($value, true) . ';';
                }
            }
            $decls[] = $this->renderProperty((string) $prop, $ty, $description);
            $hydrate[] = $this->renderHydrate((string) $prop, $ty);
            $dump[] = $this->renderDump((string) $prop, $ty);
        }
        ksort($consts);

        $out = $this->header() . "namespace SolidPing\\Generated\\Model;\n\nuse SolidPing\\Model;\n\n";
        $out .= self::docblock($title === '' ? $name . ' resource.' : $title, '') . "final class {$name} extends Model\n{\n";
        if ($consts !== []) {
            $out .= implode("\n", $consts) . "\n\n";
        }
        $out .= implode("\n\n", $decls) . "\n\n";
        $out .= "    public static function fromArray(array \$data): static\n    {\n        \$m = new self();\n        \$extra = \$data;\n\n";
        $out .= implode("\n\n", $hydrate) . "\n\n        \$m->unknownFields = \$extra;\n\n        return \$m;\n    }\n\n";
        $out .= "    public function toArray(): array\n    {\n        \$out = [];\n\n";
        $out .= implode("\n", $dump) . "\n\n        return array_merge(\$out, \$this->unknownFields);\n    }\n}\n";

        return $out;
    }

    private function renderProperty(string $prop, Ty $ty, string $description): string
    {
        $doc = $ty->isMixed() ? 'mixed' : $ty->doc() . '|null';
        $lines = self::wrap($description);
        $out = "    /**\n";
        foreach ($lines as $line) {
            $out .= '     * ' . $line . "\n";
        }
        if ($lines !== []) {
            $out .= "     *\n";
        }
        $out .= "     * @var {$doc}\n     */\n";

        return $out . "    public {$ty->native()} \${$prop} = null;";
    }

    private function renderHydrate(string $prop, Ty $ty): string
    {
        $key = var_export($prop, true);
        $out = "        \$v = \$data[{$key}] ?? null;\n";
        $assign = "\$m->{$prop} = ";
        $then = "unset(\$extra[{$key}]);";

        switch ($ty->kind) {
            case 'scalar':
                if ($ty->isMixed()) {
                    return "        if (\$v !== null) {\n            {$assign}\$v;\n            {$then}\n        }";
                }
                $cond = implode(' || ', array_map(static fn(string $s): string => 'is_' . $s . '($v)', $ty->scalars));

                return $out . "        if ({$cond}) {\n            {$assign}\$v;\n            {$then}\n        }";
            case 'model':
                return $out . "        if (\\is_array(\$v)) {\n            {$assign}{$ty->class}::fromArray(\$v);\n            {$then}\n        }";
            case 'free':
                return $out . "        if (\\is_array(\$v)) {\n            {$assign}\$v;\n            {$then}\n        }";
        }

        $inner = $ty->inner ?? new Ty('free');
        $check = $ty->kind === 'list' ? 'isListOf' : 'isMapOf';
        $pred = $inner->kind === 'scalar' && !$inner->isMixed() && count($inner->scalars) === 1
            ? "'is_" . $inner->scalars[0] . "'"
            : ($inner->kind === 'scalar' ? 'null' : "'is_array'");
        if ($inner->kind === 'scalar' && !$inner->isMixed() && count($inner->scalars) > 1) {
            $pred = 'static fn (mixed $x): bool => ' . implode(' || ', array_map(static fn(string $s): string => 'is_' . $s . '($x)', $inner->scalars));
        }
        $varDoc = $inner->kind === 'model'
            ? ($ty->kind === 'list' ? 'list<array<mixed>>' : 'array<string, array<mixed>>')
            : $ty->doc();
        $value = $inner->kind === 'model'
            ? "array_map(static fn (array \$x): {$inner->class} => {$inner->class}::fromArray(\$x), \$v)"
            : '$v';

        return $out . "        if (self::{$check}(\$v, {$pred})) {\n            /** @var {$varDoc} \$v */\n            {$assign}{$value};\n            {$then}\n        }";
    }

    private function renderDump(string $prop, Ty $ty): string
    {
        $key = var_export($prop, true);
        $value = "\$this->{$prop}";
        $inner = $ty->inner;
        if ($ty->kind === 'model') {
            $value .= '->toArray()';
        } elseif ($inner !== null && $inner->kind === 'model') {
            $value = "array_map(static fn ({$inner->class} \$x): array => \$x->toArray(), \$this->{$prop})";
        }

        return "        if (\$this->{$prop} !== null) {\n            \$out[{$key}] = {$value};\n        }";
    }

    /**
     * @param array<string, array{method: string, path: string, pathParams: list<string>, queryParams: list<array{name: string, ty: Ty, description: string}>, request: ?string, response: ?string, item: ?string, paginated: bool, body: ?string}> $operations
     */
    private function renderOperations(array $operations): string
    {
        $rows = '';
        foreach ($operations as $id => $op) {
            $query = array_map(static fn(array $q): string => var_export($q['name'], true), $op['queryParams']);
            $rows .= "        '{$id}' => [\n";
            $rows .= "            'method' => '{$op['method']}',\n";
            $rows .= "            'path' => '{$op['path']}',\n";
            $rows .= "            'pathParams' => [" . implode(', ', array_map(static fn(string $p): string => var_export($p, true), $op['pathParams'])) . "],\n";
            $rows .= "            'queryParams' => [" . implode(', ', $query) . "],\n";
            $rows .= "            'request' => " . self::classRef($op['request'], $this) . ",\n";
            $rows .= "            'response' => " . self::classRef($op['response'], $this) . ",\n";
            $rows .= "            'item' => " . self::classRef($op['item'], $this) . ",\n";
            $rows .= "            'paginated' => " . ($op['paginated'] ? 'true' : 'false') . ",\n";
            $rows .= "        ],\n";
        }

        $out = $this->header() . "namespace SolidPing\\Generated;\n\nuse SolidPing\\Generated\\Model;\nuse SolidPing\\Model as Base;\n\n";
        $out .= "/**\n * The API operations the SDK resources call: HTTP method, path template (`{org}` is injected by the\n * client), path and query parameter names, and the models of the request and the response.\n *\n * `item` is the model of the `data` items of a list response, `paginated` tells whether the\n * response carries a cursor.\n */\nfinal class Operations\n{\n";
        $out .= "    /**\n     * @var array<string, array{method: string, path: string, pathParams: list<string>, queryParams: list<string>, request: class-string<Base>|null, response: class-string<Base>|null, item: class-string<Base>|null, paginated: bool}>\n     */\n";
        $out .= "    public const array TABLE = [\n{$rows}    ];\n}\n";

        return $out;
    }

    /** Model class reference, or `null` for a schema that is not generated as a model. */
    private static function classRef(?string $name, self $generator): string
    {
        if ($name === null || !$generator->isModel($name)) {
            return 'null';
        }

        return 'Model\\' . $name . '::class';
    }

    /**
     * @param array<string, array{method: string, path: string, pathParams: list<string>, queryParams: list<array{name: string, ty: Ty, description: string}>, request: ?string, response: ?string, item: ?string, paginated: bool, body: ?string}> $operations
     */
    private function renderShapes(array $operations): string
    {
        $types = [];
        foreach ($operations as $id => $op) {
            $name = ucfirst($id) . 'Params';
            if ($op['request'] !== null && $this->isModel($op['request'])) {
                $flat = $this->flatten($op['request']);
                $props = $flat['properties'];
                ksort($props);
                $fields = [];
                foreach ($props as $prop => $schema) {
                    $optional = in_array((string) $prop, $flat['required'], true) ? '' : '?';
                    $fields[] = $prop . $optional . ': ' . $this->shapeType(self::arr($schema));
                }
                $types[$name] = $fields;
            } elseif ($op['queryParams'] !== []) {
                $fields = [];
                foreach ($op['queryParams'] as $q) {
                    $fields[] = $q['name'] . '?: ' . ($q['ty']->kind === 'scalar' ? $q['ty']->shape() : 'string');
                }
                $types[$name] = $fields;
            } elseif ($op['item'] !== null) {
                $types[$name] = null;
            }
        }
        ksort($types);

        $out = $this->header() . "namespace SolidPing\\Generated;\n\n";
        $out .= "/**\n * PHPDoc array shapes of the arguments of `create`, `update`, `list` and the incident actions.\n *\n";
        foreach ($types as $name => $fields) {
            $shape = $fields === null ? 'array<string, mixed>' : 'array{' . implode(', ', $fields) . '}';
            $out .= " * @phpstan-type {$name} {$shape}\n";
        }
        $out .= " */\nfinal class Shapes {}\n";

        return $out;
    }

    /**
     * @param array<string, mixed> $schema
     */
    private function shapeType(array $schema): string
    {
        $ty = $this->typeOf($schema);
        $shape = $ty->shape();
        if (self::arr($schema)['nullable'] ?? false) {
            $shape .= '|null';
        }

        return $shape;
    }

    private function header(): string
    {
        // No SolidPing version here (it is SOLIDPING_VERSION in the Makefile): a SolidPing release that
        // keeps the API unchanged must leave the generated files unchanged, so that it ships no SDK release.
        return "<?php\n\n// Generated from openapi.yaml. Do not edit by hand: run \"make generate\".\n\ndeclare(strict_types=1);\n\n";
    }

    private static function docblock(string $text, string $indent): string
    {
        $out = "/**\n";
        foreach (self::wrap($text) as $line) {
            $out .= $indent . ' * ' . $line . "\n";
        }

        return $out . $indent . " */\n";
    }

    /** @return list<string> */
    private static function wrap(string $text): array
    {
        $text = trim((string) preg_replace('/\s+/', ' ', str_replace('*/', '* /', $text)));
        if ($text === '') {
            return [];
        }

        return explode("\n", wordwrap($text, 96, "\n", false));
    }

    /**
     * @param array<string, mixed> $schema
     *
     * @return list<string>
     */
    private static function enumValues(array $schema): array
    {
        $values = [];
        foreach (self::arr($schema['enum'] ?? null) as $value) {
            if (is_string($value) && $value !== '') {
                $values[] = $value;
            }
        }

        return $values;
    }

    private static function constName(string $prop, string $value): string
    {
        $name = strtoupper((string) preg_replace('/(?<!^)[A-Z]/', '_$0', $prop)) . '_' . strtoupper($value);

        return trim((string) preg_replace('/[^A-Z0-9]+/', '_', $name), '_');
    }

    /** @return array<string, mixed> */
    private static function arr(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }
        $out = [];
        foreach ($value as $k => $v) {
            $out[(string) $k] = $v;
        }

        return $out;
    }

    private static function str(mixed $value): string
    {
        return is_string($value) ? $value : '';
    }

    private function clean(): void
    {
        foreach (['Model'] as $dir) {
            foreach (glob($this->outDir . '/' . $dir . '/*.php') ?: [] as $file) {
                unlink($file);
            }
        }
    }

    private function write(string $relative, string $content): void
    {
        $file = $this->outDir . '/' . $relative;
        if (!is_dir(dirname($file)) && !mkdir(dirname($file), 0o755, true) && !is_dir(dirname($file))) {
            throw new RuntimeException('cannot create ' . dirname($file));
        }
        file_put_contents($file, $content);
    }
}

if ($argc < 3) {
    fwrite(STDERR, "usage: php tools/generate.php openapi.yaml src/Generated\n");
    exit(2);
}

(new SdkGenerator($argv[1], rtrim($argv[2], '/')))->run();
