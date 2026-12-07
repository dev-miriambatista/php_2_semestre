<?php
// Funções reutilizáveis do Portal do Aluno.

/**
 * Retorna true se o e-mail tiver formato válido e false caso contrário.
 */
function validarEmail($email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Remove espaços desnecessários no início e no fim do texto.
 * Ex.: "  Maria Oliveira " => "Maria Oliveira"
 */
function limparTexto($texto): string
{
    return trim((string) $texto);
}
