<?php

declare(strict_types=1);

namespace nexadb\MoTranslator\Cache;

interface GetAllInterface
{
    /**
     * @return array<string, string>
     */
    public function getAll(): array;
}
