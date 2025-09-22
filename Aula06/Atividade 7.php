<?php

class Carro
{
    private int $velocidade = 0;

    public function acelerar(int $valor): void
    {
        $this->velocidade += $valor;
        if ($this->velocidade > 200) {
            $this->velocidade = 200;
        }
    }

    public function frear(int $valor): void
    {
        $this->velocidade -= $valor;
        if ($this->velocidade < 0) {
            $this->velocidade = 0;
        }
    }

    public function getVelocidade(): int
    {
        return $this->velocidade;
    }
}

?>