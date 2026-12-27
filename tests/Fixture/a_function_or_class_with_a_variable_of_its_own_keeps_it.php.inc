<?php

function show(array $items, array $others): void
{
    foreach ($items as $x) {
        $others[] = function (int $x) {
            return $x;
        };
        $others[] = fn (int $x) => $x;
        $others[] = new class ($x) {
            public function __construct(public int $x)
            {
            }
        };
    }
}

?>
-----
<?php

function show(array $items, array $others): void
{
    foreach ($items as $item) {
        $others[] = function (int $x) {
            return $x;
        };
        $others[] = fn (int $x) => $x;
        $others[] = new class ($item) {
            public function __construct(public int $x)
            {
            }
        };
    }
}

?>
