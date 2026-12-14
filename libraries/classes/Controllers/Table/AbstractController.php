<?php

declare(strict_types=1);

namespace nexadb\Controllers\Table;

use nexadb\Controllers\AbstractController as Controller;
use nexadb\ResponseRenderer;
use nexadb\Template;

abstract class AbstractController extends Controller
{
    /** @var string */
    protected $db;

    /** @var string */
    protected $table;

    public function __construct(ResponseRenderer $response, Template $template, string $db, string $table)
    {
        parent::__construct($response, $template);
        $this->db = $db;
        $this->table = $table;
    }
}
