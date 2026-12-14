<?php

declare(strict_types=1);

namespace nexadb\MoTranslator\Cache;

use nexadb\MoTranslator\MoParser;

interface CacheFactoryInterface
{
    public function getInstance(MoParser $parser, string $locale, string $domain): CacheInterface;
}
