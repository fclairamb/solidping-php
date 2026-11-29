<?php

declare(strict_types=1);

namespace SolidPing\Exception;

/**
 * The API answered with an error. Carries the fields of its error shape. `errorCode` is the API
 * `code` (`NOT_FOUND`, `VALIDATION_ERROR`...), a free string: a code this SDK does not know is
 * kept as is, and the exception class follows the HTTP status.
 */
class ApiException extends SolidPingException
{
    /**
     * @param list<array<mixed>> $fields field-level errors of a `VALIDATION_ERROR`
     */
    public function __construct(
        public readonly int $status,
        public readonly ?string $errorCode = null,
        public readonly string $title = '',
        public readonly ?string $detail = null,
        public readonly array $fields = [],
    ) {
        $message = $detail ?? $title;
        parent::__construct($message !== '' ? $message : 'HTTP ' . $status);
    }
}
