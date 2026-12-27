<?php

function show(array $items, array $others): void
{
    foreach ($others as $item => $other) {
        echo $item, $other;
    }

    foreach ($items as $x) {
        echo $x;
    }
}

?>
-----
<?php

function show(array $items, array $others): void
{
    foreach ($others as $item => $other) {
        echo $item, $other;
    }

    foreach ($items as $item) {
        echo $item;
    }
}

?>
