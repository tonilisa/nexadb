<?php

declare(strict_types=1);

namespace nexadb\ConfigStorage\Features;

use nexadb\Dbal\DatabaseName;
use nexadb\Dbal\TableName;

/**
 * @psalm-immutable
 */
final class DisplayFeature
{
    /** @var DatabaseName */
    public $database;

    /** @var TableName */
    public $relation;

    /** @var TableName */
    public $tableInfo;

    public function __construct(DatabaseName $database, TableName $relation, TableName $tableInfo)
    {
        $this->database = $database;
        $this->relation = $relation;
        $this->tableInfo = $tableInfo;
    }
}
