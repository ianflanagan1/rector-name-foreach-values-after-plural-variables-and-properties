<?php

function show(array $items, array $others): void
{
    foreach (range(1, 2) as $x) {
        foreach ($items as $x) {
            echo $x;
        }

        echo $x;
    }
}
