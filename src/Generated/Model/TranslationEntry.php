<?php

// Generated from openapi.yaml (SolidPing v0.62.1). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * The full text of one entry in one language. `body` is markdown and only applies to status
 * updates (a publication title has none).
 */
final class TranslationEntry extends Model
{
    /**
     * @var string|null
     */
    public ?string $body = null;

    /**
     * @var string|null
     */
    public ?string $title = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['body'] ?? null;
        if (\is_string($v)) {
            $m->body = $v;
            unset($extra['body']);
        }

        $v = $data['title'] ?? null;
        if (\is_string($v)) {
            $m->title = $v;
            unset($extra['title']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->body !== null) {
            $out['body'] = $this->body;
        }
        if ($this->title !== null) {
            $out['title'] = $this->title;
        }

        return array_merge($out, $this->unknownFields);
    }
}
