<?php
function e($valor) {
    return htmlspecialchars($valor, ENT_QUOTES, "UTF-8");
}

function moeda($valor) {
    return number_format($valor, 2, ",", ".");
}

$nome = trim($_POST["nome"] ?? "");
$produto = trim($_POST["produto"] ?? "");
$precoTexto = trim($_POST["preco"] ?? "");
$quantidadeTexto = trim($_POST["quantidade"] ?? "");
$tipo = trim($_POST["tipo"] ?? "comum");

$enviado = $_SERVER["REQUEST_METHOD"] === "POST";
$erro = "";
$resumo = false;

if ($enviado) {
    $preco = filter_var(str_replace(",", ".", $precoTexto), FILTER_VALIDATE_FLOAT);
    $quantidade = filter_var($quantidadeTexto, FILTER_VALIDATE_INT);

    if ($nome === "" || $produto === "") {
        $erro = "O nome do cliente e o produto são obrigatórios.";
    } elseif ($preco === false || $preco <= 0 || $quantidade === false || $quantidade <= 0) {
        $erro = "O preço e a quantidade devem ser maiores que zero.";
    } elseif (!in_array($tipo, ["comum", "premium"], true)) {
        $erro = "Tipo de cliente inválido.";
    } else {
        $subtotal = round($preco * $quantidade, 2);

        if ($subtotal >= 500) {
            $percentual = 10;
        } elseif ($subtotal >= 200) {
            $percentual = 5;
        } else {
            $percentual = 0;
        }

        if ($tipo === "premium") {
            $percentual += 2;
        }

        $valorDesconto = round($subtotal * $percentual / 100, 2);
        $total = $subtotal - $valorDesconto;
        $resumo = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulador de Pedido</title>
</head>
<body>
    <h1>Simulador de Pedido</h1>

    <?php if ($erro !== ""): ?>
        <p><?= e($erro) ?></p>
    <?php endif; ?>

    <?php if ($resumo): ?>
        <h2>Resumo do Pedido</h2>
        <p>Cliente: <?= e($nome) ?></p>
        <p>Produto: <?= e($produto) ?></p>
        <p>Preço unitário: R$ <?= moeda($preco) ?></p>
        <p>Quantidade: <?= $quantidade ?></p>
        <p>Subtotal: R$ <?= moeda($subtotal) ?></p>
        <p>Percentual de desconto: <?= moeda($percentual) ?>%</p>
        <p>Valor do desconto: R$ <?= moeda($valorDesconto) ?></p>
        <p>Valor final a pagar: R$ <?= moeda($total) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="nome">Nome do cliente:</label>
        <input type="text" id="nome" name="nome" value="<?= e($nome) ?>">
        <br><br>

        <label for="produto">Produto:</label>
        <input type="text" id="produto" name="produto" value="<?= e($produto) ?>">
        <br><br>

        <label for="preco">Preço unitário:</label>
        <input type="text" inputmode="decimal" id="preco" name="preco" value="<?= e($precoTexto) ?>">
        <br><br>

        <label for="quantidade">Quantidade:</label>
        <input type="number" id="quantidade" name="quantidade" min="1" value="<?= e($quantidadeTexto) ?>">
        <br><br>

        <label for="tipo">Tipo de cliente:</label>
        <select id="tipo" name="tipo">
            <option value="comum" <?= $tipo === "comum" ? "selected" : "" ?>>Comum</option>
            <option value="premium" <?= $tipo === "premium" ? "selected" : "" ?>>Premium</option>
        </select>
        <br><br>

        <button type="submit">Simular</button>
    </form>
</body>
</html>
