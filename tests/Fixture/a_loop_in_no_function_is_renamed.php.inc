<?php

$items = [1, 2];

foreach ($items as $x) {
    echo $x;
}

?>
-----
<?php

$items = [1, 2];

foreach ($items as $item) {
    echo $item;
}

?>
