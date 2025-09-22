<?php

class Pedido
{
    private array $itens = [];

    public function adicionarItem(string $item): void
    {
        $this->itens[] = $item;
    }

    public function listarItens(): array
    {
        return $this->itens;
    }
}

?>