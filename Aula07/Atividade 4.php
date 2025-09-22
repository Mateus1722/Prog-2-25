<?php

abstract class Notificacao {
    abstract public function enviar();
}

class Email extends Notificacao {
    public function enviar() {
        echo "Notificação enviada por Email.\n";
    }
}

class SMS extends Notificacao {
    public function enviar() {
        echo "Notificação enviada por SMS.\n";
    }
}

class Push extends Notificacao {
    public function enviar() {
        echo "Notificação enviada por Push.\n";
    }
}


?>