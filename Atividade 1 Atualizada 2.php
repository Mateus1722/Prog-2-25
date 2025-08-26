<?php
// Classe Carro
class Carro
{
    public string $marca;
    public string $modelo;
    public int $ano;

    public function exibirInformacoes()
    {
        echo "Marca do Carro: {$this->marca} <br>";
        echo "Modelo do Carro: {$this->modelo} <br>";
        echo "Ano do Carro: {$this->ano} <br>";
    }
}

// Código para testar a classe
echo("Carro Criado: <br>");
$meuCarro = new Carro();
$meuCarro->marca = "Volkswagen";
$meuCarro->modelo = "Gol";
$meuCarro->ano = 2017;
$meuCarro->exibirInformacoes();

echo "<br>";

echo("Carro Criado: <br>");
$outroCarro = new Carro();
$outroCarro->marca = "Chevrolet";
$outroCarro->modelo = "Onix";
$outroCarro->ano = 2023;
$outroCarro->exibirInformacoes();
?>
