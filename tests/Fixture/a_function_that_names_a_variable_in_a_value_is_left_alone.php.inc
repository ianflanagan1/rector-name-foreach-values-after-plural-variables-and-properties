<?php

function show(array $items, array $others): void
{
    echo $$others[0];

    foreach ($items as $x) {
        echo $x;
    }
}
