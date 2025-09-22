<?php

class Funcionario
{
    protected float $salario;

    public function __construct(float $salario)
    {
        $this->salario = $salario;
    }

    public function getSalario(): float
    {
        return $this->salario;
    }
}

class Gerente extends Funcionario
{
    private float $bonus = 0;

    public function definirBonus(float $bonus): void
    {
        $this->bonus = $bonus;
        $this->salario += $bonus;
    }
}

?>