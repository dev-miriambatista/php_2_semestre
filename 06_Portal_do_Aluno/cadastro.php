<?php
// Etapa 2 - sessão antes de qualquer saída HTML.
session_start();

$nome = "";
$email = "";
$idade = "";
$mensagem = "";

// Recupera a mensagem de erro (flash message) e a remove da sessão.
if (isset($_SESSION["erro"])) {
    $mensagem = (string) $_SESSION["erro"];
    unset($_SESSION["erro"]);
}

// Recupera os valores da tentativa anterior e os remove da sessão.
if (isset($_SESSION["dados_anteriores"]) && is_array($_SESSION["dados_anteriores"])) {
    $anteriores = $_SESSION["dados_anteriores"];
    $nome  = (string) ($anteriores["nome"] ?? "");
    $email = (string) ($anteriores["email"] ?? "");
    $idade = (string) ($anteriores["idade"] ?? "");
    unset($_SESSION["dados_anteriores"]);
}

include __DIR__ . "/includes/cabecalho.php";
?>
<h2>Cadastro de aluno</h2>
<?php if ($mensagem !== ""): ?>
    <p><?= htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<form method="POST" action="processar_cadastro.php">
    <label for="nome">Nome:</label>
    <input id="nome" name="nome" type="text" value="<?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>">
    <br><br>
    <label for="email">E-mail:</label>
    <input id="email" name="email" type="text" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
    <br><br>
    <label for="idade">Idade:</label>
    <input id="idade" name="idade" type="number" value="<?= htmlspecialchars((string) $idade, ENT_QUOTES, 'UTF-8') ?>">
    <br><br>
    <button type="submit">Salvar cadastro</button>
</form>
<p><a href="index.php">Voltar</a></p>
<?php
include __DIR__ . "/includes/rodape.php";
?>
