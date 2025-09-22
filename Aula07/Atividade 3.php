<?php

abstract class Pagamento {
    abstract public function processar();
}

class Cartao extends Pagamento {
    public function processar() {
        echo "Pagamento processado via Cartão.\n";
    }
}

class Pix extends Pagamento {
    public function processar() {
        echo "Pagamento processado via Pix.\n";
    }
}

class Boleto extends Pagamento {
    public function processar() {
        echo "Pagamento processado via Boleto.\n";
    }
}

?>