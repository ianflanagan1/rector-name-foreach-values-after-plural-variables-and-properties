<?php

use PhpParser\Node\Expr\Array_;

function show(Array_ $array): void
{
    foreach ($array->items as $element) {
        echo $element->byRef;
    }
}
