<?php

declare(strict_types=1);

namespace nexadb\ConfigStorage\Features;

use nexadb\Dbal\DatabaseName;
use nexadb\Dbal\TableName;

/**
 * @psalm-immutable
 */
final class UiPreferencesFeature
{
    /** @var DatabaseName */
    public $database;

    /** @var TableName */
    public $tableUiPrefs;

    public function __construct(DatabaseName $database, TableName $tableUiPrefs)
    {
        $this->database = $database;
        $this->tableUiPrefs = $tableUiPrefs;
    }
}
