<?php

declare(strict_types=1);

namespace nexadb\ConfigStorage\Features;

use nexadb\Dbal\DatabaseName;
use nexadb\Dbal\TableName;

/**
 * @psalm-immutable
 */
final class CentralColumnsFeature
{
    /** @var DatabaseName */
    public $database;

    /** @var TableName */
    public $centralColumns;

    public function __construct(DatabaseName $database, TableName $centralColumns)
    {
        $this->database = $database;
        $this->centralColumns = $centralColumns;
    }
}
