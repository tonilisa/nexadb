<?php

declare(strict_types=1);

namespace nexadb\ConfigStorage\Features;

use nexadb\Dbal\DatabaseName;
use nexadb\Dbal\TableName;

/**
 * @psalm-immutable
 */
final class UserPreferencesFeature
{
    /** @var DatabaseName */
    public $database;

    /** @var TableName */
    public $userConfig;

    public function __construct(DatabaseName $database, TableName $userConfig)
    {
        $this->database = $database;
        $this->userConfig = $userConfig;
    }
}
