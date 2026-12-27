<?php

function show(array $items, array $others): void
{
    var_dump(EXTRACT($others));

    foreach ($items as $x) {
        echo $x;
    }
}
