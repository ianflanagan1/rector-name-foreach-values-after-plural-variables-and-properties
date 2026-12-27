<?php

function show(array $items, array $others): void
{
    foreach ($items as $x) {
        foreach ($others as $y) {
            echo $x, $y;
        }
    }
}

?>
-----
<?php

function show(array $items, array $others): void
{
    foreach ($items as $item) {
        foreach ($others as $other) {
            echo $item, $other;
        }
    }
}

?>
