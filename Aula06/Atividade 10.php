<?php

class CarrinhoDeCompras
{
    private float $total = 0;

    public function adicionar(float $valor): void
    {
        if ($valor > 0) {
            $this->total += $valor;
        }
    }

    public function getTotal(): float
    {
        return $this->total;
    }
}

?>