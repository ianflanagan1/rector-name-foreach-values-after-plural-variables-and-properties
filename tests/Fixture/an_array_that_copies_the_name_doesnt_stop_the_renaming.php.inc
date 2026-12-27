<?php

function show(array $items, array $others): void
{
    foreach (range(1, 2) as $item) {
        $others[] = [$item];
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
    foreach (range(1, 2) as $item) {
        $others[] = [$item];
    }

    foreach ($items as $item) {
        echo $item;
    }
}

?>
