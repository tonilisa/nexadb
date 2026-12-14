<?php

declare(strict_types=1);

namespace nexadb\ConfigStorage\Features;

use nexadb\Dbal\DatabaseName;
use nexadb\Dbal\TableName;

/**
 * @psalm-immutable
 */
final class DatabaseDesignerSettingsFeature
{
    /** @var DatabaseName */
    public $database;

    /** @var TableName */
    public $designerSettings;

    public function __construct(DatabaseName $database, TableName $designerSettings)
    {
        $this->database = $database;
        $this->designerSettings = $designerSettings;
    }
}
