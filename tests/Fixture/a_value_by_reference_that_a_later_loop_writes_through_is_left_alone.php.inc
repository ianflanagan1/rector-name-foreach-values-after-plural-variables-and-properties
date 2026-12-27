<?php

function show(array $items, array $others): void
{
    foreach ($items as &$x) {
        $x++;
    }

    foreach (range(1, 2) as $x) {
        echo $x;
    }
}
