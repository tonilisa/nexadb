<?php

declare(strict_types=1);

namespace nexadb\ConfigStorage\Features;

use nexadb\Dbal\DatabaseName;
use nexadb\Dbal\TableName;

/**
 * @psalm-immutable
 */
final class ExportTemplatesFeature
{
    /** @var DatabaseName */
    public $database;

    /** @var TableName */
    public $exportTemplates;

    public function __construct(DatabaseName $database, TableName $exportTemplates)
    {
        $this->database = $database;
        $this->exportTemplates = $exportTemplates;
    }
}
