<?php

function show(array $items, array $others): void
{
    foreach ($items as $x) {
        $others[] = fn (int $item) => $item;
        echo $x;
    }
}

?>
-----
<?php

function show(array $items, array $others): void
{
    foreach ($items as $item) {
        $others[] = fn (int $item) => $item;
        echo $item;
    }
}

?>
