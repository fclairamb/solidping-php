<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Set on a check template: a read-only projection of its `solidping-template` label.
 */
final class TemplateInfo extends Model
{
    /**
     * The secrets a check made from the template has to provide: a declared secret field (`password`)
     * or an entry of a map secret (`secrets.PASSWORD`).
     *
     * @var list<string>|null
     */
    public ?array $expectedSecrets = null;

    /**
     * @var string|null
     */
    public ?string $visibility = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['expectedSecrets'] ?? null;
        if (self::isListOf($v, 'is_string')) {
            /** @var list<string> $v */
            $m->expectedSecrets = $v;
            unset($extra['expectedSecrets']);
        }

        $v = $data['visibility'] ?? null;
        if (\is_string($v)) {
            $m->visibility = $v;
            unset($extra['visibility']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->expectedSecrets !== null) {
            $out['expectedSecrets'] = $this->expectedSecrets;
        }
        if ($this->visibility !== null) {
            $out['visibility'] = $this->visibility;
        }

        return array_merge($out, $this->unknownFields);
    }
}
