<?php

declare(strict_types=1);

namespace SolidPing\Exception;

/** The request took longer than the `timeout` option, once the retries are used up. */
class TimeoutException extends ConnectionException {}
