<?php

function show(array $items, array $others): void
{
    foreach ($items as $k => $item) {
        echo $k, $item;
    }

    foreach (array_slice($others, $item) as $item) {
        echo $item;
    }

    foreach ($items as $x) {
        echo $x;
    }
}
