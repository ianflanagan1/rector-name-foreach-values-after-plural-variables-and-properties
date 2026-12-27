<?php

function show(array $items, array $others): void
{
    foreach ($items as $x) {
        $others[] = fn (int $item) => $item * $x;
    }
}
