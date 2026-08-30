<?php

declare(strict_types=1);

namespace FullStackAppCo\RectorExtras\Rules;

use Illuminate\Testing\PendingCommand;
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
 * Converts Artisan test assertions on the generic exit code to the explicit
 * assertion method, e.g. `assertExitCode(0)` becomes `assertSuccessful()` and
 * `assertExitCode(1)` becomes `assertFailed()`.
 */
class ArtisanExitCodeAssertionRector extends AbstractRector
{
    /**
     * Exit code mapped to the explicit `PendingCommand` assertion it becomes.
     *
     * @var array<int, string>
     */
    protected const array ASSERTIONS = [
        0 => 'assertSuccessful',
        1 => 'assertFailed',
    ];

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Convert Artisan exit code assertions to the explicit assertion method',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
$this->artisan('list')->assertExitCode(0);
$this->artisan('list')->assertExitCode(1);
CODE_SAMPLE,
                    <<<'CODE_SAMPLE'
$this->artisan('list')->assertSuccessful();
$this->artisan('list')->assertFailed();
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
        if ($node->isFirstClassCallable() || ! $this->isName($node->name, 'assertExitCode')) {
            return null;
        }

        // The artisan() helper is typed PendingCommand|int, so accept any type
        // that includes PendingCommand rather than requiring an exact match.
        $type = $this->getType($node->var);

        if ($type instanceof MixedType || ! $type->isSuperTypeOf(new ObjectType(PendingCommand::class))->yes()) {
            return null;
        }

        $args = $node->getArgs();

        // A named argument is fine: assertExitCode() has a single parameter, so
        // the only valid name is exitCode.
        if (count($args) !== 1 || $args[0]->unpack) {
            return null;
        }

        $exitCode = $args[0]->value;

        if (! $exitCode instanceof Int_ || ! isset(self::ASSERTIONS[$exitCode->value])) {
            return null;
        }

        $node->name = new Identifier(self::ASSERTIONS[$exitCode->value]);
        $node->args = [];

        return $node;
    }
}
