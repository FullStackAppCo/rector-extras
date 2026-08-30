<?php

namespace App\Tests\Rector\Fixtures;

use Illuminate\Foundation\Testing\TestCase;

class SkippedStatusAssertionsTest extends TestCase
{
    public function test_responses(int $status): void
    {
        // Status codes without an exactly equivalent assertion are left alone.
        $this->get('/')->assertStatus(204);
        $this->get('/')->assertStatus(418);
        $this->get('/')->assertStatus($status);

        // Unpacked arguments are left alone.
        $this->get('/')->assertStatus(...[200]);

        // First-class callables are left alone.
        $callable = $this->get('/')->assertStatus(...);

        // Same-named methods on other objects are left alone.
        $this->response->assertStatus(200);
    }
}
