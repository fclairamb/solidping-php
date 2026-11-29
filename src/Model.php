<?php

declare(strict_types=1);

namespace SolidPing;

/**
 * Base class of the typed results. Properties carry the API field names unchanged; a field the
 * SDK does not know (a newer server, a plugin check type) is kept and comes back in `toArray()`.
 */
abstract class Model implements \JsonSerializable
{
    /** @var array<mixed> fields of the response that have no declared property */
    protected array $unknownFields = [];

    /**
     * @param array<mixed> $data decoded JSON object
     */
    abstract public static function fromArray(array $data): static;

    /**
     * Known and unknown fields, as the API names them.
     *
     * @return array<mixed>
     */
    abstract public function toArray(): array;

    /**
     * @return array<mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    /**
     * @param (callable(mixed): bool)|null $predicate checked on every element
     *
     * @internal used by the generated models
     */
    protected static function isListOf(mixed $value, ?callable $predicate): bool
    {
        return \is_array($value) && array_is_list($value) && self::all($value, $predicate);
    }

    /**
     * @param (callable(mixed): bool)|null $predicate checked on every value
     *
     * @internal used by the generated models
     */
    protected static function isMapOf(mixed $value, ?callable $predicate): bool
    {
        if (!\is_array($value)) {
            return false;
        }
        foreach (array_keys($value) as $key) {
            if (!\is_string($key)) {
                return $value === [];
            }
        }

        return self::all($value, $predicate);
    }

    /**
     * @param array<mixed> $values
     * @param (callable(mixed): bool)|null $predicate
     */
    private static function all(array $values, ?callable $predicate): bool
    {
        if ($predicate === null) {
            return true;
        }
        foreach ($values as $value) {
            if (!$predicate($value)) {
                return false;
            }
        }

        return true;
    }
}
