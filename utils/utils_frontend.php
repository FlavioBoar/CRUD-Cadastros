<?php
function mensagem($texto, $tipo){
    echo "<div class='alert alert-$tipo' role='alert'>
    $texto
    </div>";
}

function valida_cpf($cpf_limpo) {
    return (strlen($cpf_limpo) === 11 && ctype_digit($cpf_limpo));
}

function get_form_value($campo, $linha, $dados_preenchidos) {
    if (isset($dados_preenchidos[$campo])) {
        return htmlspecialchars($dados_preenchidos[$campo]);
    }
    return htmlspecialchars($linha[$campo] ?? '');
}

function get_value($campo, $dados) {
    return htmlspecialchars($dados[$campo] ?? '');
}
?>