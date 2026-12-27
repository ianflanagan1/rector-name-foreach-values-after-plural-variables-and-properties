<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\NameForeachValuesAfterPluralVariablesAndProperties;

use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Stmt\Foreach_;

/**
 * One place in a function that names a variable.
 */
final readonly class Usage
{
    /**
     * @param list<Foreach_> $loops The loops it is anywhere in, the expression looped over included
     * @param list<Foreach_> $binders Those of the loops that give the variable a value before this place is reached
     * @param bool $isReferenced Whether the variable is made or may be made a reference here, which can outlast a loop
     */
    public function __construct(
        public Variable $variable,
        public array $loops,
        public array $binders,
        public bool $isReferenced,
    ) {
    }
}
