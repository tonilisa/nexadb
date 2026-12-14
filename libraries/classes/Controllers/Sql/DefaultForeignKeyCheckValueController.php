<?php

declare(strict_types=1);

namespace nexadb\Controllers\Sql;

use nexadb\CheckUserPrivileges;
use nexadb\Controllers\AbstractController;
use nexadb\ResponseRenderer;
use nexadb\Template;
use nexadb\Utils\ForeignKey;

final class DefaultForeignKeyCheckValueController extends AbstractController
{
    /** @var CheckUserPrivileges */
    private $checkUserPrivileges;

    public function __construct(
        ResponseRenderer $response,
        Template $template,
        CheckUserPrivileges $checkUserPrivileges
    ) {
        parent::__construct($response, $template);
        $this->checkUserPrivileges = $checkUserPrivileges;
    }

    public function __invoke(): void
    {
        $this->checkUserPrivileges->getPrivileges();
        $this->response->addJSON('default_fk_check_value', ForeignKey::isCheckEnabled());
    }
}
