<?php

namespace Payever\Tests\Unit\Payever\Core\Fake;

use Psr\Log\AbstractLogger;

/**
 * Logger that records every entry as [level, message, context].
 */
class RecordingLogger extends AbstractLogger
{
    /** @var array */
    public $records = [];

    public function log($level, $message, array $context = []): void
    {
        $this->records[] = [$level, $message, $context];
    }

    /**
     * Returns the entries of failed calls.
     */
    public function failures(): array
    {
        return array_values(array_filter($this->records, static function (array $record): bool {
            return strpos($record[1], 'HTTP Request failed') === 0;
        }));
    }

    public function failureLevels(): array
    {
        return array_column($this->failures(), 0);
    }
}
