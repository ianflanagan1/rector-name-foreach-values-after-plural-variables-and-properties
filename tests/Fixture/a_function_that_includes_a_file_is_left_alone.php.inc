<?php

function show(array $items, array $others): void
{
    require 'page.php';

    foreach ($items as $x) {
        echo $x;
    }
}
