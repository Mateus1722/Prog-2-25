<?php

class Animal {
    public function falar() {
        echo "Som genérico...\n";
    }
}

class Cachorro extends Animal {
    public function falar() {
        echo "Au Au!\n";
    }
}

class Gato extends Animal {
    public function falar() {
        echo "Miau!\n";
    }
}

?>