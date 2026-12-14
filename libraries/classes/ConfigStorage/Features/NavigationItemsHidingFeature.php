<?php

declare(strict_types=1);

namespace nexadb\ConfigStorage\Features;

use nexadb\Dbal\DatabaseName;
use nexadb\Dbal\TableName;

/**
 * @psalm-immutable
 */
final class NavigationItemsHidingFeature
{
    /** @var DatabaseName */
    public $database;

    /** @var TableName */
    public $navigationHiding;

    public function __construct(DatabaseName $database, TableName $navigationHiding)
    {
        $this->database = $database;
        $this->navigationHiding = $navigationHiding;
    }
}
