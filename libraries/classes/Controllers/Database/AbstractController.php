<?php

declare(strict_types=1);

namespace nexadb\Controllers\Database;

use nexadb\Controllers\AbstractController as Controller;
use nexadb\ResponseRenderer;
use nexadb\Template;

abstract class AbstractController extends Controller
{
    /** @var string */
    protected $db;

    public function __construct(ResponseRenderer $response, Template $template, string $db)
    {
        parent::__construct($response, $template);
        $this->db = $db;
    }
}
