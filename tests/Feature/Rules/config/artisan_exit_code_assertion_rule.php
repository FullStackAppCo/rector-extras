<?php

declare(strict_types=1);

use FullStackAppCo\RectorExtras\Rules\ArtisanExitCodeAssertionRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([ArtisanExitCodeAssertionRector::class]);
