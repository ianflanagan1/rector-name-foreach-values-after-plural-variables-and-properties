<?php

$show = function (array $items): void {
    foreach ($items as $x) {
        echo $x;
    }
};

?>
-----
<?php

$show = function (array $items): void {
    foreach ($items as $item) {
        echo $item;
    }
};

?>
