<?php
function e($valor) {
    return htmlspecialchars($valor, ENT_QUOTES, "UTF-8");
}

$cursos = [
    "desenvolvimento_web" => "Desenvolvimento Web",
    "banco_de_dados" => "Banco de Dados",
    "inteligencia_artificial" => "Inteligência Artificial",
];

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$idade = trim($_POST["idade"] ?? "");
$cidade = trim($_POST["cidade"] ?? "");
$curso = $_POST["curso"] ?? "";

$enviado = $_SERVER["REQUEST_METHOD"] === "POST";
$erro = "";
$sucesso = false;

if ($enviado) {
    $idadeNumero = filter_var($idade, FILTER_VALIDATE_INT);

    if ($nome === "") {
        $erro = "O nome é obrigatório.";
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $erro = "Informe um e-mail válido.";
    } elseif ($idadeNumero === false || $idadeNumero < 16) {
        $erro = "A idade mínima é 16 anos.";
    } elseif ($cidade === "") {
        $erro = "Informe a cidade.";
    } elseif (!array_key_exists($curso, $cursos)) {
        $erro = "Selecione um curso.";
    } else {
        $sucesso = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscrição — Workshop EventTech</title>
</head>
<body>
    <h1>Inscrição — Workshop EventTech</h1>

    <?php if ($erro !== ""): ?>
        <p><?= e($erro) ?></p>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <p>Inscrição realizada com sucesso!</p>
        <p>Participante: <?= e($nome) ?></p>
        <p>Cidade: <?= e($cidade) ?></p>
        <p>Curso: <?= e($cursos[$curso]) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="nome">Nome completo:</label>
        <input type="text" id="nome" name="nome" value="<?= e($nome) ?>">
        <br><br>

        <label for="email">E-mail:</label>
        <input type="text" id="email" name="email" value="<?= e($email) ?>">
        <br><br>

        <label for="idade">Idade:</label>
        <input type="number" id="idade" name="idade" value="<?= e($idade) ?>">
        <br><br>

        <label for="cidade">Cidade:</label>
        <input type="text" id="cidade" name="cidade" value="<?= e($cidade) ?>">
        <br><br>

        <label for="curso">Curso desejado:</label>
        <select id="curso" name="curso">
            <option value="">Selecione...</option>
            <?php foreach ($cursos as $valor => $rotulo): ?>
                <option value="<?= e($valor) ?>" <?= $curso === $valor ? "selected" : "" ?>><?= e($rotulo) ?></option>
            <?php endforeach; ?>
        </select>
        <br><br>

        <button type="submit">Inscrever-se</button>
    </form>
</body>
</html>
