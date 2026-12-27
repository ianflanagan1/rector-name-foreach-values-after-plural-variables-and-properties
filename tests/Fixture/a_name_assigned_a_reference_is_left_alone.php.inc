<?php

function show(array $items, array $others): void
{
    foreach (range(1, 2) as $item) {
        $item = &$others[0];
    }

    foreach ($items as $x) {
        echo $x;
    }
}
