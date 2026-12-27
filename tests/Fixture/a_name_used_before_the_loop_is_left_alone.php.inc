<?php

function show(array $items, array $others): void
{
    $item = 1;

    foreach ($items as $x) {
        echo $x;
    }

    echo $item;
}
