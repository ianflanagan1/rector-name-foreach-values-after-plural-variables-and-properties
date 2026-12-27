<?php

function show(array $items, array $others): void
{
    // $x2 is another name, and x no variable
    foreach ($items as $x) {
        // $x2 too
        echo $x;
    }
}

?>
-----
<?php

function show(array $items, array $others): void
{
    // $x2 is another name, and x no variable
    foreach ($items as $item) {
        // $x2 too
        echo $item;
    }
}

?>
