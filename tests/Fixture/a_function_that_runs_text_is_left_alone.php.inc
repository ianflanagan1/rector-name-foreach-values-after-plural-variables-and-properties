<?php

function show(array $items, array $others): void
{
    eval('echo 1;');

    foreach ($items as $x) {
        echo $x;
    }
}
