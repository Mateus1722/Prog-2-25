<?php
	// Classe Usuario
	class Usuario
	{
		public string $nome;
		public string $email;
		public int $idade;

		public function exibir()
		{
			echo "Nome do Usuário: {$this->nome}\n";
			echo "E-mail do Usuário: {$this->email}\n";
			echo "Idade do Usuário: {$this->idade}\n";
		}
	}

	echo("Usuário Criado: \n");
	$u = new Usuario();
	$u ->nome = "Mateus Ferreira\n";
	$u ->email = "mateusferreira@gmail.com";
	$u ->idade = 21;
	$u -> exibir();

	echo "----------------------------------";

	echo("Usuário Criado: \n");
	$u = new Usuario();
	$u ->nome = "Rhyan Meza@";
	$u ->email = "Rhyanzinho@gmail.com";
	$u ->idade = 20;
	$u -> exibir();
?>