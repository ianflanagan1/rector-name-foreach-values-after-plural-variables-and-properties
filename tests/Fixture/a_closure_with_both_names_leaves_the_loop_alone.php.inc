<?php

function show(array $items, array $others): void
{
    foreach ($items as $x) {
        $others[] = function (int $item) use ($x) {
            return $item * $x;
        };
    }
}
