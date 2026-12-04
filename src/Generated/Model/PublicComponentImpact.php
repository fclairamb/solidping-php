<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * PublicComponentImpact resource.
 */
final class PublicComponentImpact extends Model
{
    /**
     * @var string|null
     */
    public ?string $impact = null;

    /**
     * The component's public display name.
     *
     * @var string|null
     */
    public ?string $name = null;

    /**
     * The status page resource (component).
     *
     * @var string|null
     */
    public ?string $resourceUid = null;

    /**
     * @var string|null
     */
    public ?string $since = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['impact'] ?? null;
        if (\is_string($v)) {
            $m->impact = $v;
            unset($extra['impact']);
        }

        $v = $data['name'] ?? null;
        if (\is_string($v)) {
            $m->name = $v;
            unset($extra['name']);
        }

        $v = $data['resourceUid'] ?? null;
        if (\is_string($v)) {
            $m->resourceUid = $v;
            unset($extra['resourceUid']);
        }

        $v = $data['since'] ?? null;
        if (\is_string($v)) {
            $m->since = $v;
            unset($extra['since']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->impact !== null) {
            $out['impact'] = $this->impact;
        }
        if ($this->name !== null) {
            $out['name'] = $this->name;
        }
        if ($this->resourceUid !== null) {
            $out['resourceUid'] = $this->resourceUid;
        }
        if ($this->since !== null) {
            $out['since'] = $this->since;
        }

        return array_merge($out, $this->unknownFields);
    }
}
