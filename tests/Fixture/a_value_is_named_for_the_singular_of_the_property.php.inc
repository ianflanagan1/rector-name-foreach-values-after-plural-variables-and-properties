<?php

use IanFlanagan\RectorRules\NameForeachValuesAfterPluralVariablesAndProperties\Tests\Source\Basket;

function show(Basket $basket): void
{
    foreach ($basket->items as $element) {
        echo $element;
    }
}

?>
-----
<?php

use IanFlanagan\RectorRules\NameForeachValuesAfterPluralVariablesAndProperties\Tests\Source\Basket;

function show(Basket $basket): void
{
    foreach ($basket->items as $item) {
        echo $item;
    }
}

?>
