<?php

function show(array $items, array $others): void
{
    foreach ($items as $x) {
        foreach (range(1, 2) as $item) {
            echo $x, $item;
        }
    }
}
