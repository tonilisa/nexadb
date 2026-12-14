<?php

declare(strict_types=1);

namespace nexadb\Controllers\Table;

use nexadb\Controllers\Sql\SqlController;
use nexadb\RecentFavoriteTable;

/**
 * Browse recent and favorite tables chosen from navigation.
 */
class RecentFavoriteController extends AbstractController
{
    public function __invoke(): void
    {
        global $containerBuilder;

        RecentFavoriteTable::getInstance('recent')->removeIfInvalid($_REQUEST['db'], $_REQUEST['table']);

        RecentFavoriteTable::getInstance('favorite')->removeIfInvalid($_REQUEST['db'], $_REQUEST['table']);

        /** @var SqlController $controller */
        $controller = $containerBuilder->get(SqlController::class);
        $controller();
    }
}
