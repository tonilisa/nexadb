<?php

declare(strict_types=1);

namespace nexadb\Controllers\Database\Structure\CentralColumns;

use nexadb\Controllers\Database\AbstractController;
use nexadb\Controllers\Database\StructureController;
use nexadb\Database\CentralColumns;
use nexadb\DatabaseInterface;
use nexadb\Message;
use nexadb\ResponseRenderer;
use nexadb\Template;

use function __;

final class MakeConsistentController extends AbstractController
{
    /** @var DatabaseInterface */
    private $dbi;

    /** @var StructureController */
    private $structureController;

    public function __construct(
        ResponseRenderer $response,
        Template $template,
        string $db,
        DatabaseInterface $dbi,
        StructureController $structureController
    ) {
        parent::__construct($response, $template, $db);
        $this->dbi = $dbi;
        $this->structureController = $structureController;
    }

    public function __invoke(): void
    {
        global $db, $message;

        $selected = $_POST['selected_tbl'] ?? [];

        if (empty($selected)) {
            $this->response->setRequestStatus(false);
            $this->response->addJSON('message', __('No table selected.'));

            return;
        }

        $centralColumns = new CentralColumns($this->dbi);
        $error = $centralColumns->makeConsistentWithList($db, $selected);

        $message = $error instanceof Message ? $error : Message::success(__('Success!'));

        unset($_POST['submit_mult']);

        ($this->structureController)();
    }
}
