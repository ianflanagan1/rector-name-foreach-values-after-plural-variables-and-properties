<?php

$items = [1, 2];

function show(): void
{
}

foreach ($items as $x) {
    echo $x;
}

?>
-----
<?php

$items = [1, 2];

function show(): void
{
}

foreach ($items as $item) {
    echo $item;
}

?>
