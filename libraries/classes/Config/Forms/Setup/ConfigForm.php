<?php
/**
 * User preferences form
 */

declare(strict_types=1);

namespace nexadb\Config\Forms\Setup;

use nexadb\Config\Forms\BaseForm;

class ConfigForm extends BaseForm
{
    /**
     * @return array
     */
    public static function getForms()
    {
        return [
            'Config' => [
                'DefaultLang',
                'ServerDefault',
            ],
        ];
    }
}
