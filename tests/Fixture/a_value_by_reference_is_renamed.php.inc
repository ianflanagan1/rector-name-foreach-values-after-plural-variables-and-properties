<?php

function show(array $items, array $others): void
{
    foreach ($items as &$x) {
        $x++;
    }
}

?>
-----
<?php

function show(array $items, array $others): void
{
    foreach ($items as &$item) {
        $item++;
    }
}

?>
