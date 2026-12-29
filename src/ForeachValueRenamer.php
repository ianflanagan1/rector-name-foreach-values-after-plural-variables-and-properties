<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\NameForeachValuesAfterPluralVariablesAndProperties;

use IanFlanagan\RectorVariableRenames\RenameHazards;
use IanFlanagan\RectorVariableRenames\Usage;
use IanFlanagan\RectorVariableRenames\Usages;
use PhpParser\Node;
use PhpParser\Node\Stmt\Foreach_;
use PhpParser\NodeFinder;

/**
 * Renames a loop's value where that can't change what the function does.
 */
final class ForeachValueRenamer
{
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
            RenameHazards::exist($from, $to, $loop, $function)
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
     * @param callable(Node): bool $matches
     */
    private static function holds(Node $node, callable $matches): bool
    {
        $finder = new NodeFinder();

        return $finder->findFirst($node, $matches) !== null;
    }
}
