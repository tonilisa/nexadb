<?php

declare(strict_types=1);

namespace nexadb\Controllers;

class MyDashboardController extends AbstractController
{
    public function __invoke(): void
    {
        $this->render('myDashboard/index');
    }
}
