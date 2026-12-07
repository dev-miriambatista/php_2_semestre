<?php
// Etapa 3 - sessão antes de qualquer operação.
session_start();

// Funções reutilizáveis, carregadas uma única vez.
require_once __DIR__ . "/includes/funcoes.php";

// Só processa requisições POST; acesso direto pela URL volta ao formulário.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastro.php");
    exit;
}

// Recebimento dos dados.
// filter_input devolve null se o campo não foi enviado e false se for inválido.
$nome  = limparTexto(filter_input(INPUT_POST, "nome") ?? "");
$email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
$idade = filter_input(INPUT_POST, "idade", FILTER_VALIDATE_INT);

// Validação na ordem de prioridade definida.
$erro = "";
if ($nome === "") {
    $erro = "O nome é obrigatório.";
} elseif ($email === false || $email === null) {
    $erro = "Informe um e-mail válido.";
} elseif ($idade === false || $idade === null || $idade <= 0) {
    $erro = "A idade deve ser um número inteiro maior que zero.";
}

// Cadastro inválido: guarda o erro e os dados digitados e volta ao formulário.
if ($erro !== "") {
    $emailDigitado = $_POST["email"] ?? "";
    $idadeDigitada = $_POST["idade"] ?? "";

    $_SESSION["erro"] = $erro;
    $_SESSION["dados_anteriores"] = [
        "nome"  => $nome,
        "email" => is_string($emailDigitado) ? $emailDigitado : "",
        "idade" => is_string($idadeDigitada) ? $idadeDigitada : "",
    ];
    header("Location: cadastro.php");
    exit;
}

// Cadastro válido: guarda o aluno na sessão e segue para o resultado.
$_SESSION["aluno"] = [
    "nome"  => $nome,
    "email" => $email,
    "idade" => $idade,
];
$_SESSION["mensagem"] = "Cadastro realizado com sucesso!";
header("Location: resultado.php");
exit;
