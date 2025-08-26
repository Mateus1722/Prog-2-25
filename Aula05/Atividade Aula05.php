<?php

// QUESTÃO 1 - Classe Produto 

class Produto1 {
    public string $nome;
    public float $preco;
}

$produto1 = new Produto1();
$produto1->nome = "Notebook";
$produto1->preco = 3500.00;
echo "Produto: {$produto1->nome}, Preço: R$ {$produto1->preco}<br><br>";



// QUESTÃO 2 - Produto com preço privado + getters/setters

class Produto2 {
    public string $nome;
    private float $preco; 

    public function setPreco(float $preco) {
        if ($preco <= 0) {
            throw new InvalidArgumentException("O preço deve ser maior que zero.");
        }
        $this->preco = $preco;
    }

   
    public function getPreco(): float {
        return $this->preco;
    }
}

$produto2 = new Produto2();
$produto2->nome = "Celular";
$produto2->setPreco(5000.00);
echo "Produto: {$produto2->nome}, Preço: R$ {$produto2->getPreco()}<br><br>";


// QUESTÃO 3 - ContaBancaria 
class ContaBancaria1 {
    private float $saldo = 0; 

    public function depositar(float $valor) {
        if ($valor <= 0) {
            throw new InvalidArgumentException("Depósito deve ser maior que zero.");
        }
        $this->saldo += $valor;
    }

    public function sacar(float $valor) {
        if ($valor <= 0) {
            throw new InvalidArgumentException("Saque deve ser maior que zero.");
        }
        $this->saldo -= $valor;
    }

    public function getSaldo(): float {
        return $this->saldo;
    }
}

$conta1 = new ContaBancaria1();
$conta1->depositar(500);
$conta1->sacar(200);
echo "Saldo final: R$ " . $conta1->getSaldo() . "<br><br>";


// QUESTÃO 4 - Funcionário/Gerente

class Funcionario {
    protected float $salario; 
}

class Gerente extends Funcionario {
    public function setSalario(float $salario) {
        if ($salario < 0) {
            throw new InvalidArgumentException("Salário não pode ser negativo.");
        }
        $this->salario = $salario;
    }

    public function getSalario(): float {
        return $this->salario;
    }
}

$gerente = new Gerente();
$gerente->setSalario(8000);
echo "Salário do Gerente: R$ " . $gerente->getSalario() . "<br><br>";


// QUESTÃO 5 - Usuário 

class Usuario {
    private string $senha;

    public function __construct(string $senha) {
        
        $this->senha = $senha;
    }

    public function verificarSenha(string $senha): bool {
        return $this->senha === $senha;
    }
}

$user = new Usuario("123456");
echo ($user->verificarSenha("123456") ? "Senha correta" : "Senha incorreta") . "<br><br>";


// QUESTÃO 6 - Configurações 

class Config {
    protected array $parametros = []; 
}

class ConfigApp extends Config {
    public function setParametro(string $chave, $valor) {
        if (empty($chave)) {
            throw new InvalidArgumentException("A chave não pode ser vazia.");
        }
        $this->parametros[$chave] = $valor;
    }

    public function getParametro(string $chave) {
        return $this->parametros[$chave] ?? null;
    }
}

$config = new ConfigApp();
$config->setParametro("tema", "escuro");
echo "Tema configurado: " . $config->getParametro("tema") . "<br><br>";


// QUESTÃO 7 - Pedido 

class Pedido {
    private array $itens = []; 

    public function adicionarItem(string $item) {
        if (empty(trim($item))) {
            throw new InvalidArgumentException("O item não pode ser vazio.");
        }
        $this->itens[] = $item;
    }

    public function listarItens() {
        foreach ($this->itens as $item) {
            echo "- $item<br>";
        }
    }
}

$pedido = new Pedido();
$pedido->adicionarItem("Pizza");
$pedido->adicionarItem("Refrigerante");
echo "Itens do pedido:<br>";
$pedido->listarItens();
echo "<br>";


// QUESTÃO 8 - Cliente 

class Cliente {
    public string $nome;       
    protected string $cpf;     
    private string $telefone;  

    public function __construct(string $nome, string $cpf, string $telefone) {
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->telefone = $telefone;
    }

    public function getTelefone(): string {
        return $this->telefone;
    }
}

$cliente = new Cliente("João", "123.456.789-00", "99999-9999");
echo "Nome: {$cliente->nome}<br>";
echo "Telefone: " . $cliente->getTelefone() . "<br><br>";


// QUESTÃO 9 - ContaBancaria com validação de saque

class ContaBancaria2 {
    private float $saldo = 0;

    public function depositar(float $valor) {
        if ($valor <= 0) {
            throw new InvalidArgumentException("Depósito deve ser maior que zero.");
        }
        $this->saldo += $valor;
    }

    public function sacar(float $valor) {
        if ($valor <= 0) {
            throw new InvalidArgumentException("Saque deve ser maior que zero.");
        }
        if ($valor <= $this->saldo) {
            $this->saldo -= $valor;
            return true;
        }
        return false;
    }

    public function getSaldo(): float {
        return $this->saldo;
    }
}

$conta2 = new ContaBancaria2();
$conta2->depositar(300);
echo "Tentando sacar 400... ";
echo $conta2->sacar(400) ? "Saque realizado" : "Saldo insuficiente";
echo "<br><br>";


// QUESTÃO 10 - Conexão BD 

class ConexaoBD {
    private function conectar() {
        return "Conectado ao banco de dados.";
    }

    public function getConexao() {
        return $this->conectar();
    }
}

$conexao = new ConexaoBD();
echo $conexao->getConexao();
