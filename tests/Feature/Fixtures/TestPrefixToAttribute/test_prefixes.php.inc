<?php

namespace App\Tests\Rector\Fixtures;

use PHPUnit\Framework\Attributes\Depends;
use PHPUnit\Framework\TestCase;

class TestPrefixesTest extends TestCase
{
    public function test_snake_case(): void
    {
    }

    public function testCamelCase(): void
    {
    }

    #[Depends('test_snake_case')]
    public function test_with_dependency(): void
    {
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function test_already_attributed(): void
    {
    }
}

?>
-----
<?php

namespace App\Tests\Rector\Fixtures;

use PHPUnit\Framework\Attributes\Depends;
use PHPUnit\Framework\TestCase;

class TestPrefixesTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\Test]
    public function snake_case(): void
    {
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function camelCase(): void
    {
    }

    #[\PHPUnit\Framework\Attributes\Test]
    #[Depends('snake_case')]
    public function with_dependency(): void
    {
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function already_attributed(): void
    {
    }
}

?>
