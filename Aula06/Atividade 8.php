<?php

class Aluno
{
    private string $nome;
    private float $nota;

    public function __construct(string $nome, float $nota)
    {
        $this->nome = $nome;
        $this->setNota($nota);
    }

    public function setNota(float $nota): void
    {
        if ($nota >= 0 && $nota <= 10) {
            $this->nota = $nota;
        } else {
            throw new Exception("Nota inválida! Deve ser entre 0 e 10.");
        }
    }

    public function getNota(): float
    {
        return $this->nota;
    }
}

?>