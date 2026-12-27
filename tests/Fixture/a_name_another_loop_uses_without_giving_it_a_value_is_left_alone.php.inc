<?php

function show(array $items, array $others): void
{
    foreach ($others as $key => $other) {
        echo $key, $other, $item ?? 0;
    }

    foreach ($items as $x) {
        echo $x;
    }
}
