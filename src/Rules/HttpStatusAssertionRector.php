<?php

declare(strict_types=1);

namespace FullStackAppCo\RectorExtras\Rules;

use Illuminate\Testing\TestResponse;
use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\Int_;
use PHPStan\Type\MixedType;
use PHPStan\Type\ObjectType;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

/**
 * Converts HTTP test assertions on the generic status code to the explicit
 * assertion method, e.g. `assertStatus(200)` becomes `assertOk()` and
 * `assertStatus(403)` becomes `assertForbidden()`.
 */
class HttpStatusAssertionRector extends AbstractRector
{
    /**
     * Status code mapped to the explicit `TestResponse` assertion it becomes.
     *
     * Only assertions which are exactly equivalent to `assertStatus()` are
     * included, so `assertNoContent()` (which also asserts an empty body) and
     * the `assertSuccessful()` / `assertClientError()` / `assertServerError()`
     * range assertions are deliberately omitted.
     *
     * @var array<int, string>
     */
    protected const array ASSERTIONS = [
        200 => 'assertOk',
        201 => 'assertCreated',
        202 => 'assertAccepted',
        301 => 'assertMovedPermanently',
        302 => 'assertFound',
        304 => 'assertNotModified',
        307 => 'assertTemporaryRedirect',
        308 => 'assertPermanentRedirect',
        400 => 'assertBadRequest',
        401 => 'assertUnauthorized',
        402 => 'assertPaymentRequired',
        403 => 'assertForbidden',
        404 => 'assertNotFound',
        405 => 'assertMethodNotAllowed',
        406 => 'assertNotAcceptable',
        408 => 'assertRequestTimeout',
        409 => 'assertConflict',
        410 => 'assertGone',
        415 => 'assertUnsupportedMediaType',
        422 => 'assertUnprocessable',
        424 => 'assertFailedDependency',
        429 => 'assertTooManyRequests',
        500 => 'assertInternalServerError',
        503 => 'assertServiceUnavailable',
    ];

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Convert HTTP status code assertions to the explicit assertion method',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
$this->get('/')->assertStatus(200);
$this->get('/')->assertStatus(403);
CODE_SAMPLE,
                    <<<'CODE_SAMPLE'
$this->get('/')->assertOk();
$this->get('/')->assertForbidden();
CODE_SAMPLE,
                ),
            ],
        );
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [MethodCall::class];
    }

    /**
     * @param  MethodCall  $node
     */
    public function refactor(Node $node): ?MethodCall
    {
        if ($node->isFirstClassCallable() || ! $this->isName($node->name, 'assertStatus')) {
            return null;
        }

        $type = $this->getType($node->var);

        if ($type instanceof MixedType || ! $type->isSuperTypeOf(new ObjectType(TestResponse::class))->yes()) {
            return null;
        }

        $args = $node->getArgs();

        // A named argument is fine: assertStatus() has a single parameter, so
        // the only valid name is status.
        if (count($args) !== 1 || $args[0]->unpack) {
            return null;
        }

        $status = $args[0]->value;

        if (! $status instanceof Int_ || ! isset(self::ASSERTIONS[$status->value])) {
            return null;
        }

        $node->name = new Identifier(self::ASSERTIONS[$status->value]);
        $node->args = [];

        return $node;
    }
}
