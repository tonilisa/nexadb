<?php
/**
 * User preferences form
 */

declare(strict_types=1);

namespace nexadb\Config\Forms\Page;

use nexadb\Config\Forms\BaseForm;
use nexadb\Config\Forms\User\MainForm;

class BrowseForm extends BaseForm
{
    /**
     * @return array
     */
    public static function getForms()
    {
        return [
            'Browse' => MainForm::getForms()['Browse'],
        ];
    }
}
