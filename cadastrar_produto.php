<?php
function e($valor) {
    return htmlspecialchars($valor, ENT_QUOTES, "UTF-8");
}

$nome = trim($_POST["nome"] ?? "");
$categoria = trim($_POST["categoria"] ?? "");
$precoTexto = trim($_POST["preco"] ?? "");
$quantidadeTexto = trim($_POST["quantidade"] ?? "");

$enviado = $_SERVER["REQUEST_METHOD"] === "POST";
$erros = [];
$sucesso = false;

if ($enviado) {
    $preco = filter_var(str_replace(",", ".", $precoTexto), FILTER_VALIDATE_FLOAT);
    $quantidade = filter_var($quantidadeTexto, FILTER_VALIDATE_INT);

    if ($nome === "") {
        $erros[] = "O nome é obrigatório.";
    }
    if ($categoria === "") {
        $erros[] = "A categoria é obrigatória.";
    }
    if ($preco === false || $preco <= 0) {
        $erros[] = "O preço deve ser maior que zero.";
    }
    if ($quantidade === false || $quantidade < 0) {
        $erros[] = "A quantidade não pode ser negativa.";
    }

    if (empty($erros)) {
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=loja;charset=utf8mb4", "root", "", [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);

            $stmt = $pdo->prepare(
                "INSERT INTO produtos (nome, categoria, preco, quantidade)
                 VALUES (:nome, :categoria, :preco, :quantidade)"
            );
            $stmt->bindValue(":nome", $nome);
            $stmt->bindValue(":categoria", $categoria);
            $stmt->bindValue(":preco", round($preco, 2));
            $stmt->bindValue(":quantidade", $quantidade, PDO::PARAM_INT);
            $stmt->execute();

            $sucesso = true;
        } catch (PDOException $e) {
            $erros[] = "Erro ao gravar o produto no banco de dados.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produtos</title>
</head>
<body>
    <h1>Cadastro de Produtos</h1>

    <?php if (!empty($erros)): ?>
        <ul>
            <?php foreach ($erros as $mensagem): ?>
                <li><?= e($mensagem) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <p>Produto cadastrado com sucesso!</p>
    <?php endif; ?>

    <form method="POST">
        <label for="nome">Nome do produto:</label>
        <input type="text" id="nome" name="nome" value="<?= e($nome) ?>">
        <br><br>

        <label for="categoria">Categoria:</label>
        <input type="text" id="categoria" name="categoria" value="<?= e($categoria) ?>">
        <br><br>

        <label for="preco">Preço:</label>
        <input type="text" inputmode="decimal" id="preco" name="preco" value="<?= e($precoTexto) ?>">
        <br><br>

        <label for="quantidade">Quantidade em estoque:</label>
        <input type="number" id="quantidade" name="quantidade" min="0" value="<?= e($quantidadeTexto) ?>">
        <br><br>

        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>
