<?php

namespace App\Tests\Rector\Fixtures;

use Illuminate\Foundation\Testing\TestCase;

class SkippedExitCodeAssertionsTest extends TestCase
{
    public function test_commands(int $code): void
    {
        // Exit codes without an explicit assertion are left alone.
        $this->artisan('list')->assertExitCode(2);
        $this->artisan('list')->assertExitCode($code);
        $this->artisan('list')->assertExitCode(-1);

        // Unpacked arguments are left alone.
        $this->artisan('list')->assertExitCode(...[0]);

        // First-class callables are left alone.
        $callable = $this->artisan('list')->assertExitCode(...);

        // Same-named methods on other objects are left alone.
        $this->process->assertExitCode(0);
    }
}
