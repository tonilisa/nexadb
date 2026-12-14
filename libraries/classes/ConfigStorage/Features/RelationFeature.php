<?php

declare(strict_types=1);

namespace nexadb\ConfigStorage\Features;

use nexadb\Dbal\DatabaseName;
use nexadb\Dbal\TableName;

/**
 * @psalm-immutable
 */
final class RelationFeature
{
    /** @var DatabaseName */
    public $database;

    /** @var TableName */
    public $relation;

    public function __construct(DatabaseName $database, TableName $relation)
    {
        $this->database = $database;
        $this->relation = $relation;
    }
}
