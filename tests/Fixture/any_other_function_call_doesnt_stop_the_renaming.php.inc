<?php

function show(array $items, array $others): void
{
    var_dump($others);
    $others[0]();

    foreach ($items as $x) {
        echo $x;
    }
}

?>
-----
<?php

function show(array $items, array $others): void
{
    var_dump($others);
    $others[0]();

    foreach ($items as $item) {
        echo $item;
    }
}

?>
