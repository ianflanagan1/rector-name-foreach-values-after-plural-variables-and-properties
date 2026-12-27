<?php

function show(array $items, array $others): void
{
    $others[] = fn (int $item) => $item;
    $others[] = function (int $item) {
        return $item;
    };

    foreach ($items as $x) {
        echo $x;
    }
}

?>
-----
<?php

function show(array $items, array $others): void
{
    $others[] = fn (int $item) => $item;
    $others[] = function (int $item) {
        return $item;
    };

    foreach ($items as $item) {
        echo $item;
    }
}

?>
