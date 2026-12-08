<?php

// Generated from openapi.yaml. Do not edit by hand: run "make generate".

declare(strict_types=1);

namespace SolidPing\Generated\Model;

use SolidPing\Model;

/**
 * One check or check group a declared incident covers. Exactly one of `checkUid` / `checkGroupUid`
 * is set.
 */
final class IncidentTarget extends Model
{
    /**
     * @var string|null
     */
    public ?string $checkGroupName = null;

    /**
     * @var string|null
     */
    public ?string $checkGroupSlug = null;

    /**
     * @var string|null
     */
    public ?string $checkGroupUid = null;

    /**
     * @var string|null
     */
    public ?string $checkName = null;

    /**
     * @var string|null
     */
    public ?string $checkSlug = null;

    /**
     * @var string|null
     */
    public ?string $checkUid = null;

    /**
     * @var string|null
     */
    public ?string $uid = null;

    public static function fromArray(array $data): static
    {
        $m = new self();
        $extra = $data;

        $v = $data['checkGroupName'] ?? null;
        if (\is_string($v)) {
            $m->checkGroupName = $v;
            unset($extra['checkGroupName']);
        }

        $v = $data['checkGroupSlug'] ?? null;
        if (\is_string($v)) {
            $m->checkGroupSlug = $v;
            unset($extra['checkGroupSlug']);
        }

        $v = $data['checkGroupUid'] ?? null;
        if (\is_string($v)) {
            $m->checkGroupUid = $v;
            unset($extra['checkGroupUid']);
        }

        $v = $data['checkName'] ?? null;
        if (\is_string($v)) {
            $m->checkName = $v;
            unset($extra['checkName']);
        }

        $v = $data['checkSlug'] ?? null;
        if (\is_string($v)) {
            $m->checkSlug = $v;
            unset($extra['checkSlug']);
        }

        $v = $data['checkUid'] ?? null;
        if (\is_string($v)) {
            $m->checkUid = $v;
            unset($extra['checkUid']);
        }

        $v = $data['uid'] ?? null;
        if (\is_string($v)) {
            $m->uid = $v;
            unset($extra['uid']);
        }

        $m->unknownFields = $extra;

        return $m;
    }

    public function toArray(): array
    {
        $out = [];

        if ($this->checkGroupName !== null) {
            $out['checkGroupName'] = $this->checkGroupName;
        }
        if ($this->checkGroupSlug !== null) {
            $out['checkGroupSlug'] = $this->checkGroupSlug;
        }
        if ($this->checkGroupUid !== null) {
            $out['checkGroupUid'] = $this->checkGroupUid;
        }
        if ($this->checkName !== null) {
            $out['checkName'] = $this->checkName;
        }
        if ($this->checkSlug !== null) {
            $out['checkSlug'] = $this->checkSlug;
        }
        if ($this->checkUid !== null) {
            $out['checkUid'] = $this->checkUid;
        }
        if ($this->uid !== null) {
            $out['uid'] = $this->uid;
        }

        return array_merge($out, $this->unknownFields);
    }
}
