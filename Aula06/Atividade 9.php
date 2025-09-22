<?php

class Config
{
    protected array $parametros = [];
}

class ConfigSistema extends Config
{
    public function definirParametro(string $chave, string $valor): void
    {
        $this->parametros[$chave] = $valor;
    }

    public function exibirParametros(): array
    {
        return $this->parametros;
    }
}

?>