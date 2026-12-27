<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\NameForeachValuesAfterPluralVariablesAndProperties;

use PhpParser\Node;
use PhpParser\Node\ArrayItem;
use PhpParser\Node\ClosureUse;
use PhpParser\Node\Expr\ArrowFunction;
use PhpParser\Node\Expr\AssignRef;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\StaticVar;
use PhpParser\Node\Stmt\ClassLike;
use PhpParser\Node\Stmt\Foreach_;
use PhpParser\Node\Stmt\Global_;

/**
 * Finds each place in a function that names one of its variables, with those in the closures and
 * arrow functions that take the variable from it.
 */
final readonly class Usages
{
    /**
     * @return list<Usage>
     */
    public static function of(string $name, Node $function): array
    {
        return self::inChildren($name, $function, [], []);
    }

    /**
     * Whether a closure or arrow function takes the variable from the function it is in
     */
    public static function takes(Closure|ArrowFunction $function, string $name): bool
    {
        if ($function instanceof ArrowFunction) {
            return !self::hasParameter($function, $name) && self::of($name, $function) !== [];
        }

        foreach ($function->uses as $use) {
            if ($use->var->name === $name) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param list<Foreach_> $loops
     * @param list<Foreach_> $binders
     *
     * @return list<Usage>
     */
    private static function inChildren(string $name, Node $node, array $loops, array $binders): array
    {
        $bindersOfSource = $binders;

        if ($node instanceof Foreach_) {
            $loops[] = $node;

            if (self::binds($node, $name)) {
                $binders[] = $node;
            }
        }

        $usages = [];

        foreach ($node->getSubNodeNames() as $part) {
            $children = is_array($node->$part) ? $node->$part : [$node->$part];

            foreach ($children as $child) {
                if ($child instanceof Variable && $child->name === $name) {
                    $usages[] = new Usage(
                        $child,
                        $loops,
                        $node instanceof Foreach_ && $child === $node->expr ? $bindersOfSource : $binders,
                        self::makesReference($node),
                    );
                } elseif ($child instanceof Node && self::sharesVariable($child, $name)) {
                    $usages = [
                        ...$usages,
                        ...self::inChildren($name, $child, $loops, $node instanceof Foreach_ && $child === $node->expr ? $bindersOfSource : $binders),
                    ];
                }
            }
        }

        return $usages;
    }

    /**
     * Whether the variable is the same one in the node as around it, which it isn't in a function
     * or class that has variables of its own
     */
    private static function sharesVariable(Node $node, string $name): bool
    {
        if ($node instanceof Closure || $node instanceof ArrowFunction) {
            return self::takes($node, $name);
        }

        return !$node instanceof FunctionLike && !$node instanceof ClassLike;
    }

    private static function hasParameter(ArrowFunction $function, string $name): bool
    {
        foreach ($function->params as $parameter) {
            if ($parameter->var instanceof Variable && $parameter->var->name === $name) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether the loop's key or value is the variable
     */
    private static function binds(Foreach_ $loop, string $name): bool
    {
        foreach ([$loop->keyVar, $loop->valueVar] as $bound) {
            if ($bound instanceof Variable && $bound->name === $name) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether a variable directly in the node is made a reference, or may be
     */
    private static function makesReference(Node $node): bool
    {
        return $node instanceof AssignRef
            || $node instanceof Global_
            || $node instanceof StaticVar
            || ($node instanceof ArrayItem || $node instanceof ClosureUse || $node instanceof Foreach_) && $node->byRef;
    }
}
