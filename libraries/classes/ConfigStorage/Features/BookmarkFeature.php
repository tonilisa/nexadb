<?php

declare(strict_types=1);

namespace nexadb\ConfigStorage\Features;

use nexadb\Dbal\DatabaseName;
use nexadb\Dbal\TableName;

/**
 * @psalm-immutable
 */
final class BookmarkFeature
{
    /** @var DatabaseName */
    public $database;

    /** @var TableName */
    public $bookmark;

    public function __construct(DatabaseName $database, TableName $bookmark)
    {
        $this->database = $database;
        $this->bookmark = $bookmark;
    }
}
