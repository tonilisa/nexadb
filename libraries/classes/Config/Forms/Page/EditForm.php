<?php
/**
 * User preferences form
 */

declare(strict_types=1);

namespace nexadb\Config\Forms\Page;

use nexadb\Config\Forms\BaseForm;
use nexadb\Config\Forms\User\FeaturesForm;
use nexadb\Config\Forms\User\MainForm;

class EditForm extends BaseForm
{
    /**
     * @return array
     */
    public static function getForms()
    {
        return [
            'Edit' => MainForm::getForms()['Edit'],
            'Text_fields' => FeaturesForm::getForms()['Text_fields'],
        ];
    }
}
