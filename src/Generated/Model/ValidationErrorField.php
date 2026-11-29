<?php

// Generated from openapi.yaml (SolidPing v0.59.0). Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * ValidationErrorField resource.
 */
final class ValidationErrorField extends Model
{
    public const string RULE_REQUIRED = 'required';
    public const string SEVERITY_ERROR = 'error';
    public const string SEVERITY_INFO = 'info';
    public const string SEVERITY_WARNING = 'warning';

    /**
     * Stable machine identifier for the rule that produced this finding (e.g. `SLUG_TAKEN`,
     * `ORG_RATE_OVER_LIMIT`). Absent when the producer has no code to offer, in which case clients
     * fall back to `name` + `message`.
     *
     * @var string|null
     */
    public ?string $code = null;

    /**
     * Human-readable message for this field
     *
     * @var string|null
     */
    public ?string $message = null;

    /**
     * Field name the finding is about
     *
     * @var string|null
     */
    public ?string $name = null;

    /**
     * The specific check-config rule behind an `INVALID_CONFIG` finding, for clients that translate
     * the message (`required`: the field must be set). Absent when the rule has no identifier yet;
     * fall back to `message`. Known values: required.
     *
     * @var string|null
     */
    public ?string $rule = null;

    /**
     * How the finding should be treated. ABSENT MEANS `error`: the field was added after this shape
     * shipped, and a producer that omits it is always reporting a blocking error. Only `error`
     * findings make a validation response invalid; `warning` and `info` never block. Known values:
     * error, warning, info.
     *
     * @var string|null
     */
    public ?string $severity = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['code'] ?? null;
        if (\is_string($v)) {
            $m->code = $v;
            unset($extra['code']);
        }

        $v = $data['message'] ?? null;
        if (\is_string($v)) {
            $m->message = $v;
            unset($extra['message']);
        }

        $v = $data['name'] ?? null;
        if (\is_string($v)) {
            $m->name = $v;
            unset($extra['name']);
        }

        $v = $data['rule'] ?? null;
        if (\is_string($v)) {
            $m->rule = $v;
            unset($extra['rule']);
        }

        $v = $data['severity'] ?? null;
        if (\is_string($v)) {
            $m->severity = $v;
            unset($extra['severity']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->code !== null) {
            $out['code'] = $this->code;
        }
        if ($this->message !== null) {
            $out['message'] = $this->message;
        }
        if ($this->name !== null) {
            $out['name'] = $this->name;
        }
        if ($this->rule !== null) {
            $out['rule'] = $this->rule;
        }
        if ($this->severity !== null) {
            $out['severity'] = $this->severity;
        }

        return array_merge($out, $this->unknownFields);
    }
}
