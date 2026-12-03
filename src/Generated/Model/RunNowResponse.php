<?php

// Generated from openapi.yaml (SolidPing v0.62.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * RunNowResponse resource.
 */
final class RunNowResponse extends Model
{
    /**
     * @var list<array<mixed>>|null
     */
    public ?array $regions = null;

    /**
     * When the request was recorded (microsecond precision). A result with a later or equal
     * `periodStart` answers it.
     *
     * @var string|null
     */
    public ?string $requestedAt = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['regions'] ?? null;
        if (self::isListOf($v, 'is_array')) {
            /** @var list<array<mixed>> $v */
            $m->regions = $v;
            unset($extra['regions']);
        }

        $v = $data['requestedAt'] ?? null;
        if (\is_string($v)) {
            $m->requestedAt = $v;
            unset($extra['requestedAt']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->regions !== null) {
            $out['regions'] = $this->regions;
        }
        if ($this->requestedAt !== null) {
            $out['requestedAt'] = $this->requestedAt;
        }

        return array_merge($out, $this->unknownFields);
    }
}
