<?php

declare(strict_types=1);

namespace nexadb\ConfigStorage\Features;

use nexadb\Dbal\DatabaseName;
use nexadb\Dbal\TableName;

/**
 * @psalm-immutable
 */
final class SavedQueryByExampleSearchesFeature
{
    /** @var DatabaseName */
    public $database;

    /** @var TableName */
    public $savedSearches;

    public function __construct(DatabaseName $database, TableName $savedSearches)
    {
        $this->database = $database;
        $this->savedSearches = $savedSearches;
    }
}
