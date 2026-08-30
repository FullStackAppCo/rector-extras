<?php

declare(strict_types=1);

use FullStackAppCo\RectorExtras\Rules\NativeStringFunctionToStrRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([NativeStringFunctionToStrRector::class]);
