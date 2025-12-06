<?php
    require_once '../../utils/verifica_autenticacao.php';
    require_once '../Model/conexao.php';
    require_once '../../utils/utils_frontend.php';

    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);           
    $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS);
    $endereco = filter_input(INPUT_POST, 'endereco', FILTER_SANITIZE_SPECIAL_CHARS);
    $nascimento = filter_input(INPUT_POST, 'nascimento', FILTER_SANITIZE_SPECIAL_CHARS);
    $cpf = filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_SPECIAL_CHARS);
    $plano = filter_input(INPUT_POST, 'plano', FILTER_SANITIZE_SPECIAL_CHARS);

    $erros = [];

    if (empty($nome)) {
        $erros[] = "O campo **Nome completo** é obrigatório.";
    }

    $cpf_limpo = preg_replace('/[^0-9]/', '', $cpf);
    $telefone_limpo = preg_replace('/[^0-9]/', '', $telefone);
    
    if (!empty($cpf)) {
        if (!is_numeric($cpf_limpo)) {
            $erros[] = "O campo **CPF** deve conter apenas números.";
        } else if (!valida_cpf($cpf_limpo)) {
             $erros[] = "O **CPF** é inválido. Ele deve ter 11 dígitos numéricos (sem pontuação).";
        }
    }

    if (!empty($telefone) && !is_numeric($telefone_limpo)) {
        $erros[] = "O campo **Telefone** deve conter apenas números.";
    }


    if (empty($erros)) {
        
        $sql = "INSERT INTO `socio`(`nome`, `cpf`, `telefone`, `endereco`, `email`, `nascimento`, `plano`) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssssss", $nome, $cpf, $telefone, $endereco, $email, $nascimento, $plano);

            if(mysqli_stmt_execute($stmt)){
                
                mysqli_stmt_close($stmt);
                
                $nome_adm = $_SESSION["nome"] ?? "ADM Desconhecido";
                $mensagem_log = "$nome_adm criou o cadastro $nome";
                registrar_log($conn, $mensagem_log);

                $_SESSION['mensagem'] = ["$nome cadastrado com sucesso!", 'success'];
                header("Location: ../View/pesquisa.php"); 
                exit;
            } else {
                $erros[] = "Erro ao cadastrar no banco de dados: " . mysqli_error($conn);
            }
        } else {
            $erros[] = "Erro na preparação da consulta: " . mysqli_error($conn);
        }

    }

    if (!empty($erros)) {
        $_SESSION['erros'] = $erros;
        $_SESSION['dados_preenchidos'] = $_POST;
        
        header('Location: cadastro.php'); 
        exit;
    }
?>