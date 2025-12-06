<?php
require_once '../Model/conexao.php';
require_once '../../utils/utils_frontend.php';

global $conn;
$mensagem = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];
    $senha_confirmar = $_POST["senha_confirmar"];

    if (empty($nome) || empty($email) || empty($senha) || empty($senha_confirmar)) {
        mensagem("Preencha todos os campos.", "danger");
    } elseif ($senha !== $senha_confirmar) {
        mensagem("As senhas não coincidem.", "danger");
    } else {
        
        $sql = "SELECT id FROM adm WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $param_email);
            $param_email = $email;
            
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                
                if (mysqli_stmt_num_rows($stmt) == 1) {
                    mensagem("Este e-mail já está cadastrado.", "danger");
                } else {
                    
                    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
                    
                    $sql_insert = "INSERT INTO adm (nome, email, senha) VALUES (?, ?, ?)";
                    $stmt_insert = mysqli_prepare($conn, $sql_insert);

                    if ($stmt_insert) {
                        mysqli_stmt_bind_param($stmt_insert, "sss", $param_nome, $param_email, $param_senha_hash);
                        $param_nome = $nome;
                        $param_email = $email;
                        $param_senha_hash = $senha_hash;
                        
                        if (mysqli_stmt_execute($stmt_insert)) {
                            mensagem("Usuário $nome criado com sucesso! Faça login para entrar.", "success");
                            // Redirecionamento de sucesso para a página de login
                            echo '<p class="mt-3">Você será redirecionado para a tela de login em 3 segundos. Caso contrário, <a href="../../index.php?p=login">clique aqui</a>.</p>';
                            echo '<meta http-equiv="refresh" content="3;url=../../index.php?p=login">';
                        } else {
                            mensagem("Erro ao cadastrar: " . mysqli_error($conn), "danger");
                        }
                        mysqli_stmt_close($stmt_insert);
                    }
                }
            } else {
                mensagem("Ocorreu um erro no banco de dados. Tente novamente mais tarde.", "danger");
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Novo Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2>Crie sua conta</h2>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <div class="form-group">
                        <label>Nome</label>
                        <input type="text" name="nome" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Senha</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Confirmar Senha</label>
                        <input type="password" name="senha_confirmar" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Cadastrar</button>
                    <p class="mt-3">Já tem uma conta? <a href="../../index.php?p=login">Faça Login</a>.</p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>