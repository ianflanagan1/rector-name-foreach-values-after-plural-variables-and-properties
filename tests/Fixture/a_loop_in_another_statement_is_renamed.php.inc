<?php

function show(array $items, array $others): void
{
    if ($items !== []) {
        foreach ($items as $x) {
            echo $x;
        }
    }
}

?>
-----
<?php

function show(array $items, array $others): void
{
    if ($items !== []) {
        foreach ($items as $item) {
            echo $item;
        }
    }
}

?>
