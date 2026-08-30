<?php

declare(strict_types=1);

use FullStackAppCo\RectorExtras\Rules\HttpStatusAssertionRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([HttpStatusAssertionRector::class]);
