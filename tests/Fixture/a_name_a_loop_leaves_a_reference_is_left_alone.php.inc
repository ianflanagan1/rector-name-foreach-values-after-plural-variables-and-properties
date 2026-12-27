<?php

function show(array $items, array $graph): void
{
    foreach ($graph as $k => &$item) {
        $item++;
    }

    foreach ($items as $x) {
        echo $x;
    }
}
