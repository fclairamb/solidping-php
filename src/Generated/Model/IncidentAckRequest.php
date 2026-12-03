<?php

// Generated from openapi.yaml (SolidPing v0.62.1). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Optional note recorded with the acknowledge/resolve action.
 */
final class IncidentAckRequest extends Model
{
    /**
     * @var string|null
     */
    public ?string $note = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['note'] ?? null;
        if (\is_string($v)) {
            $m->note = $v;
            unset($extra['note']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->note !== null) {
            $out['note'] = $this->note;
        }

        return array_merge($out, $this->unknownFields);
    }
}
