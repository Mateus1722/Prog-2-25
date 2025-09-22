<?php
class Cliente
	{
		private string $nome;
		private string $cpf;

		// Construtor
		public function __construct(string $nome, string $cpf)
		{
			$this->nome = $nome;
			$this->setCpf($cpf); 
		}

		public function getNome(): string
		{
			return $this->nome;
		}

		public function setNome(string $nome): void
		{
			$this->nome = $nome;
		}

		public function getCpf(): string
		{
			return $this->cpf;
		}

		public function setCpf(string $cpf): void
		{
			if ($this->validarCpf($cpf)) {
				$this->cpf = $cpf;
			} else {
				throw new Exception("CPF inválido!");
			}
		}

		private function validarCpf(string $cpf): bool
		{
			
			$cpf = preg_replace('/[^0-9]/', '', $cpf);

			
			if (strlen($cpf) != 11) {
				return false;
			}

			if (preg_match('/(\d)\1{10}/', $cpf)) {
				return false;
			}

			for ($t = 9; $t < 11; $t++) {
				$soma = 0;
				for ($i = 0; $i < $t; $i++) {
					$soma += $cpf[$i] * (($t + 1) - $i);
				}
				$digito = ((10 * $soma) % 11) % 10;
				if ($cpf[$t] != $digito) {
					return false;
				}
			}

			return true;
		}
	}

	
	$p = new Produto("Caneta", 5.50);
	echo $p->getPreco(); 

	echo "<br>";
	
	$p->setPreco(7.00);
	echo $p->getPreco(); 

	echo "<br><br>";

	 =============================
	try {
		$c = new Cliente("Mateus", "12345678909"); 
		echo "Cliente: " . $c->getNome() . " - CPF: " . $c->getCpf();
	} catch (Exception $e) {
		echo $e->getMessage();
	}

?>