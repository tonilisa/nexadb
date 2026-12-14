<?php

declare(strict_types=1);

namespace nexadb\Controllers\Database\CentralColumns;

use nexadb\Controllers\Database\AbstractController;
use nexadb\Database\CentralColumns;
use nexadb\ResponseRenderer;
use nexadb\Template;

final class PopulateColumnsController extends AbstractController
{
    /** @var CentralColumns */
    private $centralColumns;

    public function __construct(
        ResponseRenderer $response,
        Template $template,
        string $db,
        CentralColumns $centralColumns
    ) {
        parent::__construct($response, $template, $db);
        $this->centralColumns = $centralColumns;
    }

    public function __invoke(): void
    {
        $columns = $this->centralColumns->getColumnsNotInCentralList($this->db, $_POST['selectedTable']);
        $this->render('database/central_columns/populate_columns', ['columns' => $columns]);
    }
}
