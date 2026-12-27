<?php

function show(array $items, array $others): void
{
    foreach ($items as $item) {
        foreach ($items as $x) {
            echo $item, $x;
        }
    }
}
