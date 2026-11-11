<?php
function e($valor) {
    return htmlspecialchars($valor, ENT_QUOTES, "UTF-8");
}

$nome = trim($_POST["nome"] ?? "");
$curso = trim($_POST["curso"] ?? "");
$idade = trim($_POST["idade"] ?? "");

$enviado = $_SERVER["REQUEST_METHOD"] === "POST";
$invalido = false;
$valido = false;

if ($enviado) {
    $idadeValida = filter_var($idade, FILTER_VALIDATE_INT) !== false && (int) $idade > 0;

    if ($nome === "" || !$idadeValida) {
        $invalido = true;
    } else {
        $valido = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aluno</title>
</head>
<body>
    <h1>Cadastro de Aluno</h1>

    <?php if ($invalido): ?>
        <p>Existem dados inválidos. Verifique o nome e a idade.</p>
    <?php endif; ?>

    <?php if ($valido): ?>
        <h2>Resumo</h2>
        <p>Nome: <?= e($nome) ?></p>
        <p>Curso: <?= e($curso) ?></p>
        <p>Idade: <?= e($idade) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" value="<?= e($nome) ?>">
        <br><br>

        <label for="curso">Curso:</label>
        <input type="text" id="curso" name="curso" value="<?= e($curso) ?>">
        <br><br>

        <label for="idade">Idade:</label>
        <input type="number" id="idade" name="idade" value="<?= e($idade) ?>">
        <br><br>

        <button type="submit">Enviar</button>
    </form>
</body>
</html>
