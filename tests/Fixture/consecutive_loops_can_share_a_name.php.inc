<?php

function show(array $items, array $others): void
{
    foreach ($items as $item) {
        echo $item;
    }

    $items = $others;

    foreach ($items as $x) {
        echo $x;
    }
}

?>
-----
<?php

function show(array $items, array $others): void
{
    foreach ($items as $item) {
        echo $item;
    }

    $items = $others;

    foreach ($items as $item) {
        echo $item;
    }
}

?>
