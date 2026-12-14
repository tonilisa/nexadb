<?php

declare(strict_types=1);

namespace nexadb\Controllers\Database\MultiTableQuery;

use nexadb\Controllers\AbstractController;
use nexadb\Database\MultiTableQuery;

final class QueryController extends AbstractController
{
    public function __invoke(): void
    {
        $params = [
            'sql_query' => $_POST['sql_query'],
            'db' => $_POST['db'] ?? $_GET['db'] ?? null,
        ];

        $this->response->addHTML(MultiTableQuery::displayResults($params['sql_query'], $params['db']));
    }
}
