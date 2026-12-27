<?php

function show(array $items, array $others): void
{
    var_dump(COMPACT('items'));

    foreach ($items as $x) {
        echo $x;
    }
}
