<?php

namespace App\Tests\Rector\Fixtures;

use Illuminate\Foundation\Testing\TestCase;

class ExitCodeAssertionsTest extends TestCase
{
    public function test_commands(): void
    {
        $this->artisan('list')->assertExitCode(0);
        $this->artisan('list')->assertExitCode(1);
        $this->artisan('list')->expectsOutput('Done')->assertExitCode(0);
        $this->artisan('list')->assertExitCode(exitCode: 0);
    }
}

?>
-----
<?php

namespace App\Tests\Rector\Fixtures;

use Illuminate\Foundation\Testing\TestCase;

class ExitCodeAssertionsTest extends TestCase
{
    public function test_commands(): void
    {
        $this->artisan('list')->assertSuccessful();
        $this->artisan('list')->assertFailed();
        $this->artisan('list')->expectsOutput('Done')->assertSuccessful();
        $this->artisan('list')->assertSuccessful();
    }
}

?>
