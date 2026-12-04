<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * Colour overrides of one mode, each a
 */
final class ThemeTokens extends Model
{
    /**
     * @var string|null
     */
    public ?string $background = null;

    /**
     * @var string|null
     */
    public ?string $border = null;

    /**
     * @var string|null
     */
    public ?string $brand = null;

    /**
     * @var string|null
     */
    public ?string $card = null;

    /**
     * @var string|null
     */
    public ?string $cardForeground = null;

    /**
     * @var string|null
     */
    public ?string $foreground = null;

    /**
     * @var string|null
     */
    public ?string $primary = null;

    /**
     * @var string|null
     */
    public ?string $statusError = null;

    /**
     * @var string|null
     */
    public ?string $statusOk = null;

    /**
     * Partial outage color (a declared component impact).
     *
     * @var string|null
     */
    public ?string $statusPartial = null;

    /**
     * @var string|null
     */
    public ?string $statusWarning = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['background'] ?? null;
        if (\is_string($v)) {
            $m->background = $v;
            unset($extra['background']);
        }

        $v = $data['border'] ?? null;
        if (\is_string($v)) {
            $m->border = $v;
            unset($extra['border']);
        }

        $v = $data['brand'] ?? null;
        if (\is_string($v)) {
            $m->brand = $v;
            unset($extra['brand']);
        }

        $v = $data['card'] ?? null;
        if (\is_string($v)) {
            $m->card = $v;
            unset($extra['card']);
        }

        $v = $data['cardForeground'] ?? null;
        if (\is_string($v)) {
            $m->cardForeground = $v;
            unset($extra['cardForeground']);
        }

        $v = $data['foreground'] ?? null;
        if (\is_string($v)) {
            $m->foreground = $v;
            unset($extra['foreground']);
        }

        $v = $data['primary'] ?? null;
        if (\is_string($v)) {
            $m->primary = $v;
            unset($extra['primary']);
        }

        $v = $data['statusError'] ?? null;
        if (\is_string($v)) {
            $m->statusError = $v;
            unset($extra['statusError']);
        }

        $v = $data['statusOk'] ?? null;
        if (\is_string($v)) {
            $m->statusOk = $v;
            unset($extra['statusOk']);
        }

        $v = $data['statusPartial'] ?? null;
        if (\is_string($v)) {
            $m->statusPartial = $v;
            unset($extra['statusPartial']);
        }

        $v = $data['statusWarning'] ?? null;
        if (\is_string($v)) {
            $m->statusWarning = $v;
            unset($extra['statusWarning']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->background !== null) {
            $out['background'] = $this->background;
        }
        if ($this->border !== null) {
            $out['border'] = $this->border;
        }
        if ($this->brand !== null) {
            $out['brand'] = $this->brand;
        }
        if ($this->card !== null) {
            $out['card'] = $this->card;
        }
        if ($this->cardForeground !== null) {
            $out['cardForeground'] = $this->cardForeground;
        }
        if ($this->foreground !== null) {
            $out['foreground'] = $this->foreground;
        }
        if ($this->primary !== null) {
            $out['primary'] = $this->primary;
        }
        if ($this->statusError !== null) {
            $out['statusError'] = $this->statusError;
        }
        if ($this->statusOk !== null) {
            $out['statusOk'] = $this->statusOk;
        }
        if ($this->statusPartial !== null) {
            $out['statusPartial'] = $this->statusPartial;
        }
        if ($this->statusWarning !== null) {
            $out['statusWarning'] = $this->statusWarning;
        }

        return array_merge($out, $this->unknownFields);
    }
}
