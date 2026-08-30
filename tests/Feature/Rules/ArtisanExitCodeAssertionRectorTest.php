<?php

declare(strict_types=1);

namespace FullStackAppCo\RectorExtras\Tests\Feature\Rules;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Rector\Testing\Fixture\FixtureFileFinder;
use Rector\Testing\PHPUnit\AbstractRectorTestCase;

class ArtisanExitCodeAssertionRectorTest extends AbstractRectorTestCase
{
    public static function provider(): Iterator
    {
        return FixtureFileFinder::yieldDirectory(__DIR__.'/../Fixtures/ArtisanExitCodeAssertion');
    }

    public function provideConfigFilePath(): string
    {
        return __DIR__.'/config/artisan_exit_code_assertion_rule.php';
    }

    #[Test]
    #[DataProvider('provider')]
    public function it_converts_exit_code_assertions(string $filePath): void
    {
        $this->doTestFile($filePath);
    }
}
