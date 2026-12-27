<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\NameForeachValuesAfterPluralVariablesAndProperties;

use PhpParser\Node;
use PhpParser\Node\Expr\ArrowFunction;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\Eval_;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\Include_;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\Foreach_;
use PhpParser\NodeFinder;

/**
 * Renames a loop's value where that can't change what the function does.
 */
final class ForeachValueRenamer
{
    /** Functions that read or write the variables of the function that calls them by name */
    private const array VARIABLE_FUNCTIONS = ['compact', 'extract', 'get_defined_vars'];

    /**
     * Renames the value everywhere in the loop, or leaves the loop alone where something else in
     * the function might notice.
     *
     * @param Node $function The function the loop is in, or the file for one in no function
     *
     * @return bool Whether it renamed the value
     */
    public function rename(string $from, string $to, Foreach_ $loop, Node $function): bool
    {
        $usages = Usages::of($from, $function);
        $usagesOfNew = Usages::of($to, $function);

        if (
            self::namesVariablesInValues($function)
            || self::isNamedInAComment($from, $loop)
            || self::aClosureMixes($from, $to, $loop)
            || !self::isFreeOutside($loop, $usages)
            || !self::isUnusedIn($loop, $usagesOfNew)
            || !self::isFreeOutside($loop, $usagesOfNew)
        ) {
            return false;
        }

        foreach ($usages as $usage) {
            if (in_array($loop, $usage->binders, true)) {
                $usage->variable->name = $to;
            }
        }

        return true;
    }

    /**
     * Whether the loop can give the variable values, or stop giving it them, without anything
     * outside noticing: each place outside that names it is in another loop that gives it a value
     * first, and nothing makes it a reference, through which a later loop would write.
     *
     * @param list<Usage> $usages Each place that names the variable
     */
    private static function isFreeOutside(Foreach_ $loop, array $usages): bool
    {
        $outside = array_filter($usages, static fn (Usage $usage): bool => !in_array($loop, $usage->binders, true));

        if ($outside === []) {
            return true;
        }

        foreach ($usages as $usage) {
            if ($usage->isReferenced) {
                return false;
            }
        }

        foreach ($outside as $usage) {
            if (!self::isBoundApartFrom($loop, $usage)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Whether a loop that doesn't hold this one gives the variable its value
     */
    private static function isBoundApartFrom(Foreach_ $loop, Usage $usage): bool
    {
        foreach ($usage->binders as $binder) {
            if (!self::holds($binder, static fn (Node $node): bool => $node === $loop)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param list<Usage> $usages Each place that names the variable
     */
    private static function isUnusedIn(Foreach_ $loop, array $usages): bool
    {
        foreach ($usages as $usage) {
            if (in_array($loop, $usage->loops, true)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Whether anything in the function can reach a variable by a name held in a value, or runs
     * code from elsewhere among its variables
     */
    private static function namesVariablesInValues(Node $function): bool
    {
        return self::holds($function, static fn (Node $node): bool => $node instanceof Include_
            || $node instanceof Eval_
            || $node instanceof Variable && !is_string($node->name)
            || $node instanceof FuncCall && $node->name instanceof Name && in_array($node->name->toLowerString(), self::VARIABLE_FUNCTIONS, true));
    }

    private static function isNamedInAComment(string $name, Foreach_ $loop): bool
    {
        return self::holds($loop, static function (Node $node) use ($name): bool {
            foreach ($node->getComments() as $comment) {
                if (preg_match('/\$' . $name . '\b/', $comment->getText()) === 1) {
                    return true;
                }
            }

            return false;
        });
    }

    /**
     * Whether a closure or arrow function in the loop takes the first variable from the function
     * and has another of its own with the second's name
     */
    private static function aClosureMixes(string $taken, string $own, Foreach_ $loop): bool
    {
        return self::holds($loop, static fn (Node $node): bool => ($node instanceof Closure || $node instanceof ArrowFunction)
            && Usages::takes($node, $taken)
            && self::holds($node, static fn (Node $inner): bool => $inner instanceof Variable && $inner->name === $own));
    }

    /**
     * @param callable(Node): bool $matches
     */
    private static function holds(Node $node, callable $matches): bool
    {
        $finder = new NodeFinder();

        return $finder->findFirst($node, $matches) !== null;
    }
}
