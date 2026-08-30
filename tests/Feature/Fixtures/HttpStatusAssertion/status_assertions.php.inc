<?php

namespace App\Tests\Rector\Fixtures;

use Illuminate\Foundation\Testing\TestCase;

class StatusAssertionsTest extends TestCase
{
    public function test_responses(): void
    {
        $this->get('/')->assertStatus(200);
        $this->post('/')->assertStatus(201);
        $this->get('/')->assertStatus(302);
        $this->get('/')->assertStatus(401);
        $this->get('/')->assertStatus(403);
        $this->get('/')->assertStatus(404);
        $this->post('/')->assertStatus(422);
        $this->get('/')->assertStatus(500);
        $this->get('/')->assertStatus(503);
        $this->getJson('/')->assertStatus(200);
        $this->get('/')->assertHeader('X-Foo', 'bar')->assertStatus(200);
        $this->get('/')->assertStatus(status: 200);
    }
}

?>
-----
<?php

namespace App\Tests\Rector\Fixtures;

use Illuminate\Foundation\Testing\TestCase;

class StatusAssertionsTest extends TestCase
{
    public function test_responses(): void
    {
        $this->get('/')->assertOk();
        $this->post('/')->assertCreated();
        $this->get('/')->assertFound();
        $this->get('/')->assertUnauthorized();
        $this->get('/')->assertForbidden();
        $this->get('/')->assertNotFound();
        $this->post('/')->assertUnprocessable();
        $this->get('/')->assertInternalServerError();
        $this->get('/')->assertServiceUnavailable();
        $this->getJson('/')->assertOk();
        $this->get('/')->assertHeader('X-Foo', 'bar')->assertOk();
        $this->get('/')->assertOk();
    }
}

?>
