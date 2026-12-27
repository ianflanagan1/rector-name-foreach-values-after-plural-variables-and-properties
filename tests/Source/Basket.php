<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\NameForeachValuesAfterPluralVariablesAndProperties\Tests\Source;

final readonly class Basket
{
    /**
     * @param list<int> $items
     */
    public function __construct(public array $items)
    {
    }
}
