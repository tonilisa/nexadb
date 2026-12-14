<?php

declare(strict_types=1);

require './vendor/autoload.php';

$files = [
    'big' => './tests/data/big.mo',
    'little' => './tests/data/little.mo',
];

$start = microtime(true);

for ($i = 0; $i < 2000; ++$i) {
    foreach ($files as $domain => $filename) {
        $translator = new nexadb\MoTranslator\Translator(
            new nexadb\MoTranslator\Cache\ApcuCache(
                new nexadb\MoTranslator\MoParser($filename), 'foo', $domain
            )
        );
        $translator->gettext('Column');
    }
}

$end = microtime(true);

$diff = $end - $start;

echo 'Execution took ' . $diff . ' seconds' . "\n";
