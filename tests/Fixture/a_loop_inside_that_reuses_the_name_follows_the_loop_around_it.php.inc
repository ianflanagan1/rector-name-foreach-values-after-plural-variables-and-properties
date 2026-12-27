<?php

function show(array $items, array $others): void
{
    foreach ($items as $x) {
        foreach ($others as $x) {
            echo $x;
        }
    }
}

?>
-----
<?php

function show(array $items, array $others): void
{
    foreach ($items as $item) {
        foreach ($others as $item) {
            echo $item;
        }
    }
}

?>
