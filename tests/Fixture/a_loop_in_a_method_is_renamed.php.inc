<?php

final class Shop
{
    public function show(array $items): void
    {
        foreach ($items as $x) {
            echo $x;
        }
    }
}

?>
-----
<?php

final class Shop
{
    public function show(array $items): void
    {
        foreach ($items as $item) {
            echo $item;
        }
    }
}

?>
