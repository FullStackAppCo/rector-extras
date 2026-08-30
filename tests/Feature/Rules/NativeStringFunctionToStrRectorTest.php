<?php

declare(strict_types=1);

namespace FullStackAppCo\RectorExtras\Tests\Feature\Rules;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Rector\Testing\Fixture\FixtureFileFinder;
use Rector\Testing\PHPUnit\AbstractRectorTestCase;

class NativeStringFunctionToStrRectorTest extends AbstractRectorTestCase
{
    public static function provider(): Iterator
    {
        return FixtureFileFinder::yieldDirectory(__DIR__.'/../Fixtures/NativeStringFunctionToStr');
    }

    public function provideConfigFilePath(): string
    {
        return __DIR__.'/config/native_string_function_to_str_rule.php';
    }

    #[Test]
    #[DataProvider('provider')]
    public function it_converts_native_string_functions_to_str(string $filePath): void
    {
        $this->doTestFile($filePath);
    }
}
