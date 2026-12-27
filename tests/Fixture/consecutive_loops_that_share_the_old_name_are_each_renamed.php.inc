<?php

function show(array $items, array $others): void
{
    foreach ($items as $x) {
        echo $x;
    }

    foreach ($others as $x) {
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

    foreach ($others as $other) {
        echo $other;
    }
}

?>
