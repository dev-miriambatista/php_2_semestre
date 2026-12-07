<?php
function e($valor) {
    return htmlspecialchars($valor, ENT_QUOTES, "UTF-8");
}

$nome = trim($_POST["nome"] ?? "");
$nota1 = trim($_POST["nota1"] ?? "");
$nota2 = trim($_POST["nota2"] ?? "");

$enviado = $_SERVER["REQUEST_METHOD"] === "POST";
$erro = "";
$media = "";
$situacao = "";

if ($enviado) {
    $n1 = filter_var(str_replace(",", ".", $nota1), FILTER_VALIDATE_FLOAT);
    $n2 = filter_var(str_replace(",", ".", $nota2), FILTER_VALIDATE_FLOAT);

    if ($nome === "") {
        $erro = "O nome do aluno é obrigatório.";
    } elseif ($n1 === false || $n2 === false || $n1 < 0 || $n1 > 10 || $n2 < 0 || $n2 > 10) {
        $erro = "Existe uma nota inválida. As notas devem estar entre 0 e 10.";
    } else {
        $mediaCalculada = round(($n1 + $n2) / 2, 2);
        $media = number_format($mediaCalculada, 2, ",", ".");

        if ($mediaCalculada >= 7) {
            $situacao = "APROVADO";
        } elseif ($mediaCalculada >= 4) {
            $situacao = "RECUPERAÇÃO";
        } else {
            $situacao = "REPROVADO";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Média</title>
</head>
<body>
    <h1>Situação Acadêmica</h1>

    <?php if ($erro !== ""): ?>
        <p><?= e($erro) ?></p>
    <?php endif; ?>

    <?php if ($situacao !== ""): ?>
        <p>Aluno: <?= e($nome) ?></p>
        <p>Média: <?= $media ?></p>
        <p>Situação: <?= $situacao ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" value="<?= e($nome) ?>">
        <br><br>

        <label for="nota1">Nota 1:</label>
        <input type="text" inputmode="decimal" id="nota1" name="nota1" value="<?= e($nota1) ?>">
        <br><br>

        <label for="nota2">Nota 2:</label>
        <input type="text" inputmode="decimal" id="nota2" name="nota2" value="<?= e($nota2) ?>">
        <br><br>

        <button type="submit">Calcular</button>
    </form>
</body>
</html>
