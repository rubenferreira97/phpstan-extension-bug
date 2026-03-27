<?php

namespace Demo;

// This file intentionally contains a PHPStan error (missing type hint)
function add($a, $b) {
    return $a + $b;
}

echo add(1, 2);
