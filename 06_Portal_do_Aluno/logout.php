<?php
// Etapa 5 - recupera a sessão atual.
session_start();

// Remove todas as variáveis da sessão (aluno, mensagens, dados temporários).
session_unset();

// Destrói a sessão no servidor.
session_destroy();

// Volta à página inicial e interrompe o script.
header("Location: index.php");
exit;
