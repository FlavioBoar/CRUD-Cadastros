<?php
    require_once '../../utils/verifica_autenticacao.php';
    require_once '../Model/conexao.php';
    require_once '../../utils/utils_frontend.php';

    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <title>Processando Exclusão</title>
  </head>
  <body>
    <div class="container">
        <div class="row">
            <?php
                $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
                $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
                
                $sql = "DELETE FROM `socio` WHERE id = ?";
                $stmt = mysqli_prepare($conn, $sql);

                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "i", $id);
                    
                    if(mysqli_stmt_execute($stmt)){
                        
                        mysqli_stmt_close($stmt);

                        $nome_adm = $_SESSION["nome"] ?? "ADM Desconhecido";
                        $mensagem_log = "$nome_adm Excluiu o cadastro $nome";
                        registrar_log($conn, $mensagem_log);
                        
                        mensagem("$nome EXCLUIDO com sucesso!", 'success');
                    }else{
                        mensagem("Credenciais de $nome NÃO foram excluidos. Erro: " . mysqli_error($conn), 'danger');
                    }
                } else {
                    mensagem("Erro na preparação da consulta: " . mysqli_error($conn), 'danger');
                }
            ?>
        </div>
        <a href="../View/pesquisa.php" class="btn btn-primary">Voltar</a>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>