<?php

declare(strict_types=1);

namespace nexadb\Controllers;

use nexadb\ResponseRenderer;
use nexadb\Template;
use nexadb\ThemeManager;

class ThemesController extends AbstractController
{
    /** @var ThemeManager */
    private $themeManager;

    public function __construct(ResponseRenderer $response, Template $template, ThemeManager $themeManager)
    {
        parent::__construct($response, $template);
        $this->themeManager = $themeManager;
    }

    public function __invoke(): void
    {
        $themes = $this->themeManager->getThemesArray();
        $themesList = $this->template->render('home/themes', ['themes' => $themes]);
        $this->response->setAjax(true);
        $this->response->addJSON('themes', $themesList);
    }
}
