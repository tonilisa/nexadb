<?php

declare(strict_types=1);

namespace nexadb\Controllers;

final class DatabaseController extends AbstractController
{
    public function __invoke(): void
    {
        global $dblist;

        $this->response->addJSON(['databases' => $dblist->databases]);
    }
}
