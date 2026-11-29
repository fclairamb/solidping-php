<?php

declare(strict_types=1);

namespace SolidPing\Exception;

/** The server could not be reached (DNS, refused, reset...), once the retries are used up. */
class ConnectionException extends SolidPingException {}
