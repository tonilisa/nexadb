<?php

declare(strict_types=1);

namespace nexadb\ConfigStorage\Features;

use nexadb\Dbal\DatabaseName;
use nexadb\Dbal\TableName;

/**
 * @psalm-immutable
 */
final class SqlHistoryFeature
{
    /** @var DatabaseName */
    public $database;

    /** @var TableName */
    public $history;

    public function __construct(DatabaseName $database, TableName $history)
    {
        $this->database = $database;
        $this->history = $history;
    }
}
