<?php

declare(strict_types=1);

namespace nexadb\Controllers\Table\Structure;

use nexadb\Controllers\Sql\SqlController;
use nexadb\Controllers\Table\AbstractController;
use nexadb\Controllers\Table\StructureController;
use nexadb\ResponseRenderer;
use nexadb\Template;

final class AddKeyController extends AbstractController
{
    /** @var SqlController */
    private $sqlController;

    /** @var StructureController */
    private $structureController;

    public function __construct(
        ResponseRenderer $response,
        Template $template,
        string $db,
        string $table,
        SqlController $sqlController,
        StructureController $structureController
    ) {
        parent::__construct($response, $template, $db, $table);
        $this->sqlController = $sqlController;
        $this->structureController = $structureController;
    }

    public function __invoke(): void
    {
        global $reload;

        ($this->sqlController)();

        $reload = true;

        ($this->structureController)();
    }
}
