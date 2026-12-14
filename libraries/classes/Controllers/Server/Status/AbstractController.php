<?php

declare(strict_types=1);

namespace nexadb\Controllers\Server\Status;

use nexadb\Controllers\AbstractController as Controller;
use nexadb\ResponseRenderer;
use nexadb\Server\Status\Data;
use nexadb\Template;

abstract class AbstractController extends Controller
{
    /** @var Data */
    protected $data;

    public function __construct(ResponseRenderer $response, Template $template, Data $data)
    {
        parent::__construct($response, $template);
        $this->data = $data;
    }
}
