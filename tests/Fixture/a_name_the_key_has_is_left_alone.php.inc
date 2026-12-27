<?php

function show(array $items, array $others): void
{
    foreach ($items as $item => $x) {
        echo $item, $x;
    }
}
