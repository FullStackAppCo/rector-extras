<?php

namespace App\Tests\Rector\Fixtures;

use Illuminate\Foundation\Testing\TestCase;

class StatusAssertionsTest extends TestCase
{
    public function test_responses(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/')->assertStatus(201);
        $this->get('/')->assertStatus(202);
        $this->get('/')->assertStatus(301);
        $this->get('/')->assertStatus(302);
        $this->get('/')->assertStatus(304);
        $this->get('/')->assertStatus(307);
        $this->get('/')->assertStatus(308);
        $this->get('/')->assertStatus(400);
        $this->get('/')->assertStatus(401);
        $this->get('/')->assertStatus(402);
        $this->get('/')->assertStatus(403);
        $this->get('/')->assertStatus(404);
        $this->get('/')->assertStatus(405);
        $this->get('/')->assertStatus(406);
        $this->get('/')->assertStatus(408);
        $this->get('/')->assertStatus(409);
        $this->get('/')->assertStatus(410);
        $this->get('/')->assertStatus(415);
        $this->get('/')->assertStatus(422);
        $this->get('/')->assertStatus(424);
        $this->get('/')->assertStatus(429);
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
        $this->get('/')->assertCreated();
        $this->get('/')->assertAccepted();
        $this->get('/')->assertMovedPermanently();
        $this->get('/')->assertFound();
        $this->get('/')->assertNotModified();
        $this->get('/')->assertTemporaryRedirect();
        $this->get('/')->assertPermanentRedirect();
        $this->get('/')->assertBadRequest();
        $this->get('/')->assertUnauthorized();
        $this->get('/')->assertPaymentRequired();
        $this->get('/')->assertForbidden();
        $this->get('/')->assertNotFound();
        $this->get('/')->assertMethodNotAllowed();
        $this->get('/')->assertNotAcceptable();
        $this->get('/')->assertRequestTimeout();
        $this->get('/')->assertConflict();
        $this->get('/')->assertGone();
        $this->get('/')->assertUnsupportedMediaType();
        $this->get('/')->assertUnprocessable();
        $this->get('/')->assertFailedDependency();
        $this->get('/')->assertTooManyRequests();
        $this->get('/')->assertInternalServerError();
        $this->get('/')->assertServiceUnavailable();
        $this->getJson('/')->assertOk();
        $this->get('/')->assertHeader('X-Foo', 'bar')->assertOk();
        $this->get('/')->assertOk();
    }
}

?>
