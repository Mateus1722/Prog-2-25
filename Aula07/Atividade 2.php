<?php

class Calculadora {
    public function somar($a, $b, $c = null) {
        if ($c !== null) {
            return $a + $b + $c;
        }
        return $a + $b;
    }
}

?>