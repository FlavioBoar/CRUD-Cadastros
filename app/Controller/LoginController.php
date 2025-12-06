<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once '../Model/conexao.php';
global $conn;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];
    $login_sucesso = false;
    $mensagem_erro = "E-mail ou senha incorretos.";

    if (empty($email) || empty($senha)) {
        $_SESSION['mensagem'] = ["Preencha todos os campos.", "danger"];
        header("location: ../../index.php?p=login");
        exit;
    }

    $sql = "SELECT id, nome, email, senha FROM adm WHERE email = ?";
    
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $param_email);
        $param_email = $email;

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) == 1) {
                
                mysqli_stmt_bind_result($stmt, $id, $nome, $email_bd, $hashed_password);
                
                if (mysqli_stmt_fetch($stmt)) {
                   
                    if (password_verify($senha, $hashed_password)) {
                        
                        $_SESSION["loggedin"] = true;
                        $_SESSION["id"] = $id;
                        $_SESSION["nome"] = $nome;
                        $_SESSION["email"] = $email_bd;

                        $login_sucesso = true;
                        
                    } else {
                        $_SESSION['mensagem'] = [$mensagem_erro, "danger"];
                    }
                }
            } else {
                $_SESSION['mensagem'] = [$mensagem_erro, "danger"];
            }
        } else {
            $_SESSION['mensagem'] = ["Ocorreu um erro no banco de dados. Tente novamente mais tarde.", "danger"];
        }
        mysqli_stmt_close($stmt);
    } else {
         $_SESSION['mensagem'] = ["Erro interno de preparação da consulta.", "danger"];
    }
    
    if ($login_sucesso) {
        header("location: ../../index.php?p=home");
        exit;
    } else {
        header("location: ../../index.php?p=login");
        exit;
    }
} else {
    header("location: ../../index.php?p=login");
    exit;
}
?>