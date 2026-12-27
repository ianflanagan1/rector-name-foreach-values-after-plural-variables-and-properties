<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\NameForeachValuesAfterPluralVariablesAndProperties;

use IanFlanagan\PhpstanRules\NoMisnamedForeachValuesOverPluralVariablesAndProperties\ForeachValueNames;
use Override;
use PhpParser\Node;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\Stmt\ClassLike;
use PhpParser\Node\Stmt\Foreach_;
use PHPStan\Analyser\Scope;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PhpParser\Node\FileNode;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;

/**
 * Names each foreach value for the singular of the plural variable or property it loops over.
 * ForeachValueNames, which the PHPStan rule that reports what this one leaves also asks, decides
 * the name, and ForeachValueRenamer whether the value can take it safely.
 */
final class NameForeachValuesAfterPluralVariablesAndPropertiesRector extends AbstractRector implements DocumentedRuleInterface
{
    public function __construct(private readonly ForeachValueRenamer $renamer)
    {
    }

    #[Override]
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Name each foreach value for the singular of the plural variable or property it loops over', [
            new CodeSample(
                <<<'CODE_SAMPLE'
                    foreach ($classes as $c) {
                        echo $c;
                    }
                    CODE_SAMPLE,
                <<<'CODE_SAMPLE'
                    foreach ($classes as $class) {
                        echo $class;
                    }
                    CODE_SAMPLE,
            ),
        ]);
    }

    /**
     * What a variable belongs to: a function, or the file for one in no function. A loop alone
     * wouldn't show what else uses the names.
     *
     * @return array<class-string<Node>>
     */
    #[Override]
    public function getNodeTypes(): array
    {
        return [FileNode::class, FunctionLike::class];
    }

    #[Override]
    public function refactor(Node $node): ?Node
    {
        // Composer and Rector both run in the project's root
        $names = new ForeachValueNames((string) getcwd());
        $misnamedValues = [];

        // Every name is decided before any changes, since a scope knows variables by their old ones
        foreach (self::loopsIn($node) as $loop) {
            $scope = $loop->getAttribute(AttributeKey::SCOPE);
            $value = $scope instanceof Scope ? $names->misnamedValue($loop, $scope) : null;

            if ($value !== null) {
                $misnamedValues[] = [$loop, $value];
            }
        }

        $isChanged = false;

        foreach ($misnamedValues as [$loop, $value]) {
            $isChanged = $this->renamer->rename($value->name, $value->expected, $loop, $node) || $isChanged;
        }

        return $isChanged ? $node : null;
    }

    /**
     * The loops in the function or file itself, and none in a function or class within it.
     * Each comes after those inside it, whose values its own renaming can rename too.
     *
     * @return list<Foreach_>
     */
    private static function loopsIn(Node $node): array
    {
        $loops = [];

        foreach ($node->getSubNodeNames() as $part) {
            $children = is_array($node->$part) ? $node->$part : [$node->$part];

            foreach ($children as $child) {
                if (!$child instanceof Node || $child instanceof FunctionLike || $child instanceof ClassLike) {
                    continue;
                }

                $loops = [...$loops, ...self::loopsIn($child)];

                if ($child instanceof Foreach_) {
                    $loops[] = $child;
                }
            }
        }

        return $loops;
    }
}
