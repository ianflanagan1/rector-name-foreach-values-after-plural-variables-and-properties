<?php

function show(array $items, array $others): void
{
    foreach ($items as $x) {
        $others[] = function () use ($others, $x) {
            return $x;
        };
        $others[] = fn (int $by) => $x * $by;
    }
}

?>
-----
<?php

function show(array $items, array $others): void
{
    foreach ($items as $item) {
        $others[] = function () use ($others, $item) {
            return $item;
        };
        $others[] = fn (int $by) => $item * $by;
    }
}

?>
