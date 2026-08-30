<?php

declare(strict_types=1);

namespace FullStackAppCo\RectorExtras\Rules;

use Illuminate\Support\Str;
use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name\FullyQualified;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

/**
 * Converts native PHP string functions to their equivalent `Str` helper methods,
 * e.g. `str_replace($a, $b, $c)` becomes `Str::replace($a, $b, $c)`.
 *
 * Only functions whose `Str` counterpart accepts the same arguments in the same
 * order are converted, so the rewrite is a drop-in replacement. Note that the
 * `Str` helpers are multibyte-aware where the native functions are not.
 */
class NativeStringFunctionToStrRector extends AbstractRector
{
    /**
     * Native function name mapped to the `Str` method it becomes, and the
     * maximum number of arguments for which the signatures stay compatible.
     *
     * @var array<string, array{0: string, 1: int}>
     */
    protected const array FUNCTIONS = [
        'lcfirst' => ['lcfirst', 1],
        'ltrim' => ['ltrim', 2],
        'mb_strlen' => ['length', 2],
        'mb_strpos' => ['position', 4],
        'mb_strtolower' => ['lower', 1],
        'mb_strtoupper' => ['upper', 1],
        'mb_substr' => ['substr', 4],
        'rtrim' => ['rtrim', 2],
        'str_contains' => ['contains', 2],
        'str_ends_with' => ['endsWith', 2],
        'str_repeat' => ['repeat', 2],
        'str_replace' => ['replace', 3],
        'str_starts_with' => ['startsWith', 2],
        'str_word_count' => ['wordCount', 1],
        'strlen' => ['length', 1],
        'strpos' => ['position', 3],
        'strrev' => ['reverse', 1],
        'strtolower' => ['lower', 1],
        'strtoupper' => ['upper', 1],
        'substr' => ['substr', 3],
        'substr_count' => ['substrCount', 4],
        'substr_replace' => ['substrReplace', 4],
        'trim' => ['trim', 2],
        'ucfirst' => ['ucfirst', 1],
        'ucwords' => ['ucwords', 2],
        'wordwrap' => ['wordWrap', 4],
    ];

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Convert native PHP string functions to their equivalent Str helper methods',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
$slug = str_replace(' ', '-', strtolower($title));
$isDraft = str_starts_with($status, 'draft');
CODE_SAMPLE,
                    <<<'CODE_SAMPLE'
$slug = Str::replace(' ', '-', Str::lower($title));
$isDraft = Str::startsWith($status, 'draft');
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
        return [FuncCall::class];
    }

    /**
     * @param  FuncCall  $node
     */
    public function refactor(Node $node): ?StaticCall
    {
        if ($node->isFirstClassCallable()) {
            return null;
        }

        $name = $this->getName($node);

        if ($name === null || ! isset(self::FUNCTIONS[$name])) {
            return null;
        }

        [$method, $maxArgs] = self::FUNCTIONS[$name];

        $args = $node->getArgs();

        // Extra arguments (e.g. str_replace's by-reference $count) have no Str
        // equivalent, and named arguments may not match the Str parameter names.
        if ($args === [] || count($args) > $maxArgs) {
            return null;
        }

        foreach ($args as $arg) {
            if ($arg->name !== null || $arg->unpack) {
                return null;
            }
        }

        return new StaticCall(
            new FullyQualified(Str::class),
            new Identifier($method),
            $node->args,
        );
    }
}
