<?php

declare(strict_types=1);

namespace FullStackAppCo\RectorExtras\Rules;

use PhpParser\Node;
use PhpParser\Node\Attribute;
use PhpParser\Node\AttributeGroup;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name\FullyQualified;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Type\ObjectType;
use PHPUnit\Framework\Attributes\Depends;
use PHPUnit\Framework\Attributes\DependsUsingDeepClone;
use PHPUnit\Framework\Attributes\DependsUsingShallowClone;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

/**
 * Converts PHPUnit test methods named with the `test` prefix to the `#[Test]`
 * attribute, e.g. `test_it_works()` becomes `#[Test] it_works()` and
 * `testItWorks()` becomes `#[Test] itWorks()`.
 */
class TestPrefixToAttributeRector extends AbstractRector
{
    protected const string TEST_CASE = TestCase::class;

    protected const string TEST_ATTRIBUTE = Test::class;

    /**
     * Attributes whose first argument names a test method of the same class.
     *
     * @var list<string>
     */
    protected const array DEPENDS_ATTRIBUTES = [
        Depends::class,
        DependsUsingDeepClone::class,
        DependsUsingShallowClone::class,
    ];

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Convert test-prefixed PHPUnit test methods to the #[Test] attribute',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
class ExampleTest extends TestCase
{
    public function test_it_works(): void
    {
    }
}
CODE_SAMPLE,
                    <<<'CODE_SAMPLE'
class ExampleTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\Test]
    public function it_works(): void
    {
    }
}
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
        return [Class_::class];
    }

    /**
     * @param  Class_  $node
     */
    public function refactor(Node $node): ?Class_
    {
        if (! $this->isObjectType($node, new ObjectType(self::TEST_CASE))) {
            return null;
        }

        $renames = [];

        foreach ($node->getMethods() as $method) {
            $name = $this->renamedTo($method);

            // Leave a method alone when its new name is already taken.
            if ($name === null || $node->getMethod($name) instanceof ClassMethod) {
                continue;
            }

            $renames[$method->name->toString()] = $name;
            $method->name = new Identifier($name);

            if (! $this->hasTestAttribute($method)) {
                array_unshift($method->attrGroups, new AttributeGroup([
                    new Attribute(new FullyQualified(self::TEST_ATTRIBUTE)),
                ]));
            }
        }

        if ($renames === []) {
            return null;
        }

        $this->renameDependencies($node, $renames);

        return $node;
    }

    /**
     * The name a test method takes once its prefix is dropped, or null when
     * it is not a prefixed test. PHPUnit runs any public method starting with
     * "test", but only "test_" and "testUpper" names can lose the prefix and
     * still read as intended.
     */
    protected function renamedTo(ClassMethod $method): ?string
    {
        if (! $method->isPublic() || $method->isStatic() || $method->isAbstract()) {
            return null;
        }

        $name = $method->name->toString();

        if (preg_match('/^test_+([a-z_]\w*)$/i', $name, $matches) === 1) {
            return $matches[1];
        }

        if (preg_match('/^test([A-Z]\w*)$/', $name, $matches) === 1) {
            return lcfirst($matches[1]);
        }

        return null;
    }

    protected function hasTestAttribute(ClassMethod $method): bool
    {
        foreach ($method->attrGroups as $group) {
            foreach ($group->attrs as $attribute) {
                if ($this->isName($attribute->name, self::TEST_ATTRIBUTE)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Point #[Depends] attributes at the renamed methods so dependencies
     * between tests in the class survive the rename.
     *
     * @param  array<string, string>  $renames
     */
    protected function renameDependencies(Class_ $class, array $renames): void
    {
        foreach ($class->getMethods() as $method) {
            foreach ($method->attrGroups as $group) {
                foreach ($group->attrs as $attribute) {
                    if (! $this->isNames($attribute->name, self::DEPENDS_ATTRIBUTES)) {
                        continue;
                    }

                    $target = $attribute->args[0]->value ?? null;

                    if ($target instanceof String_ && isset($renames[$target->value])) {
                        $attribute->args[0]->value = new String_($renames[$target->value]);
                    }
                }
            }
        }
    }
}
