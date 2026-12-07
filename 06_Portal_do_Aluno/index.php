<?php
// Etapa 1 - a sessão deve ser iniciada antes de qualquer saída HTML.
session_start();

// Cabeçalho compartilhado (abre o HTML).
include __DIR__ . "/includes/cabecalho.php";
?>
<h2>Portal do Aluno</h2>
<p>Bem-vindo ao sistema de cadastro do Senac!</p>
<p><a href="cadastro.php">Cadastrar aluno</a></p>
<p><a href="resultado.php">Consultar meu cadastro</a></p>
<p><a href="logout.php">Sair</a></p>
<?php
// Rodapé compartilhado (fecha o HTML).
include __DIR__ . "/includes/rodape.php";
?>
