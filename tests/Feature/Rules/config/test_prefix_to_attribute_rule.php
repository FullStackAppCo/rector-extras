<?php

declare(strict_types=1);

use FullStackAppCo\RectorExtras\Rules\TestPrefixToAttributeRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([TestPrefixToAttributeRector::class]);
