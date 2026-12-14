<?php

declare(strict_types=1);

namespace nexadb\Controllers\Export;

use nexadb\Controllers\AbstractController;
use nexadb\Controllers\Database\ExportController;
use nexadb\ResponseRenderer;
use nexadb\Template;

use function __;

final class TablesController extends AbstractController
{
    /** @var ExportController */
    private $exportController;

    public function __construct(ResponseRenderer $response, Template $template, ExportController $exportController)
    {
        parent::__construct($response, $template);
        $this->exportController = $exportController;
    }

    public function __invoke(): void
    {
        if (empty($_POST['selected_tbl'])) {
            $this->response->setRequestStatus(false);
            $this->response->addJSON('message', __('No table selected.'));

            return;
        }

        ($this->exportController)();
    }
}
