<?php

// Generated from openapi.yaml (SolidPing v0.62.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Structured theme of a status page, rendered by status0 as CSS variables.
 */
final class ThemeSettings extends Model
{
    /**
     * @var ThemeTokens|null
     */
    public ?ThemeTokens $dark = null;

    /**
     * @var ThemeTokens|null
     */
    public ?ThemeTokens $light = null;

    /**
     * Corner radius in px, both modes.
     *
     * @var int|null
     */
    public ?int $radius = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['dark'] ?? null;
        if (\is_array($v)) {
            $m->dark = ThemeTokens::fromArray($v);
            unset($extra['dark']);
        }

        $v = $data['light'] ?? null;
        if (\is_array($v)) {
            $m->light = ThemeTokens::fromArray($v);
            unset($extra['light']);
        }

        $v = $data['radius'] ?? null;
        if (\is_int($v)) {
            $m->radius = $v;
            unset($extra['radius']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->dark !== null) {
            $out['dark'] = $this->dark->toArray();
        }
        if ($this->light !== null) {
            $out['light'] = $this->light->toArray();
        }
        if ($this->radius !== null) {
            $out['radius'] = $this->radius;
        }

        return array_merge($out, $this->unknownFields);
    }
}
