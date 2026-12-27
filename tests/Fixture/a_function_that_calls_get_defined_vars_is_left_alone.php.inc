<?php

function show(array $items, array $others): void
{
    var_dump(GET_DEFINED_VARS());

    foreach ($items as $x) {
        echo $x;
    }
}
