<?php

namespace App\Tests\Rector\Fixtures;

use PHPUnit\Framework\TestCase;

class SkippedTestPrefixesTest extends TestCase
{
    public function test(): void
    {
    }

    public function testable(): void
    {
    }

    protected function test_helper(): void
    {
    }

    public static function test_provider(): array
    {
        return [];
    }

    public function test_taken(): void
    {
    }

    public function taken(): void
    {
    }
}

class NotATestCase
{
    public function test_something(): void
    {
    }
}

?>
