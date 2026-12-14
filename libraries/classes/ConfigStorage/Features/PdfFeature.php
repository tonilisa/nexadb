<?php

declare(strict_types=1);

namespace nexadb\ConfigStorage\Features;

use nexadb\Dbal\DatabaseName;
use nexadb\Dbal\TableName;

/**
 * @psalm-immutable
 */
final class PdfFeature
{
    /** @var DatabaseName */
    public $database;

    /** @var TableName */
    public $pdfPages;

    /** @var TableName */
    public $tableCoords;

    public function __construct(DatabaseName $database, TableName $pdfPages, TableName $tableCoords)
    {
        $this->database = $database;
        $this->pdfPages = $pdfPages;
        $this->tableCoords = $tableCoords;
    }
}
