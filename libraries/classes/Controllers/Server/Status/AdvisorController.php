<?php

declare(strict_types=1);

namespace nexadb\Controllers\Server\Status;

use nexadb\Advisor;
use nexadb\ResponseRenderer;
use nexadb\Server\Status\Data;
use nexadb\Template;

/**
 * Displays the advisor feature
 */
class AdvisorController extends AbstractController
{
    /** @var Advisor */
    private $advisor;

    public function __construct(ResponseRenderer $response, Template $template, Data $data, Advisor $advisor)
    {
        parent::__construct($response, $template, $data);
        $this->advisor = $advisor;
    }

    public function __invoke(): void
    {
        $data = [];
        if ($this->data->dataLoaded) {
            $data = $this->advisor->run();
        }

        $this->render('server/status/advisor/index', ['data' => $data]);
    }
}
