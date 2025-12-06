<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    $erros = $_SESSION['erros_alteracao'] ?? [];
    $dados_preenchidos = $_SESSION['dados_preenchidos_alteracao'] ?? [];

    unset($_SESSION['erros_alteracao']);
    unset($_SESSION['dados_preenchidos_alteracao']);

    function get_form_value($campo, $linha, $dados_preenchidos) {
        if (isset($dados_preenchidos[$campo])) {
            return htmlspecialchars($dados_preenchidos[$campo]);
        }
        return htmlspecialchars($linha[$campo] ?? '');
    }
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <title>Alteração de Cadastros</title>
  </head>
  <body>
    <?php
        global $conn;

        $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT) ?? ($dados_preenchidos['id'] ?? '');

        if (!$id) {
            mensagem("ID do cadastro não encontrado para edição.", 'danger');
            echo '<a href="../../index.php?p=pesquisa" class="btn btn-primary mt-3">Voltar à Pesquisa</a>';
            exit;
        }

        $sql = "SELECT * FROM socio WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $linha = mysqli_fetch_assoc($resultado);
        mysqli_stmt_close($stmt);

        if (!$linha && empty($dados_preenchidos)) {
             mensagem("Cadastro com ID $id não encontrado.", 'danger');
             echo '<a href="../../index.php?p=pesquisa" class="btn btn-primary mt-3">Voltar à Pesquisa</a>';
             exit;
        }
    ?>
    <div class="container">
        <div class="row">
            <div class="col">
                <h1>Alteração de Cadastro (ID: <?= $linha['id'] ?>)</h1>
                
                <?php if (!empty($erros)): ?>
                    <?php
                        $mensagem_erro = "A alteração não pôde ser realizada. Motivos: <ul>";
                        foreach ($erros as $erro) {
                            $mensagem_erro .= "<li>" . $erro . "</li>";
                        }
                        $mensagem_erro .= "</ul>";
                        
                        mensagem($mensagem_erro, 'danger');
                    ?>
                <?php endif; ?>

                <form action="../../index.php?p=cadastro_alterar" method="POST">
                    <input type="hidden" name="id" value="<?= $linha['id'] ?? $dados_preenchidos['id'] ?>">

                    <div class="form-group">
                        <label for="nome">Nome completo *</label>
                        <input type="text" class="form-control" name="nome" required
                               value="<?= get_form_value('nome', $linha, $dados_preenchidos) ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" name="email"
                               value="<?= get_form_value('email', $linha, $dados_preenchidos) ?>">
                    </div>
                    <div class="form-group">
                        <label for="telefone">Telefone</label>
                        <input type="tel" class="form-control" name="telefone"
                               value="<?= get_form_value('telefone', $linha, $dados_preenchidos) ?>"
                               inputmode="numeric" pattern="[0-9]*" onkeypress="return isNumberKey(event)">
                    </div>
                    <div class="form-group">
                        <label for="endereco">Endereço</label>
                        <input type="text" class="form-control" name="endereco"
                               value="<?= get_form_value('endereco', $linha, $dados_preenchidos) ?>">
                    </div>
                    <div class="form-group">
                        <label for="nascimento">Data de nascimento</label>
                        <input type="date" class="form-control" name="nascimento"
                               value="<?= get_form_value('nascimento', $linha, $dados_preenchidos) ?>">
                    </div>
                    <div class="form-group">
                        <label for="cpf">CPF</label>
                        <input type="text" class="form-control" name="cpf"
                               value="<?= get_form_value('cpf', $linha, $dados_preenchidos) ?>"
                               inputmode="numeric" pattern="[0-9]*" onkeypress="return isNumberKey(event)" required>
                    </div>
                    <div class="form-group">
                       <label for="plano">Planos:</label><br>
                            <select id="plano" name="plano">
                                <option value="individual" <?= get_form_value('plano', $linha, $dados_preenchidos) == 'individual' ? 'selected' : '' ?>>Individual</option>
                                <option value="familiar" <?= get_form_value('plano', $linha, $dados_preenchidos) == 'familiar' ? 'selected' : '' ?>>Familiar</option>
                            </select>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-success">Salvar Alterações</button>
                    </div>
                </form>
                <a href="../../index.php?p=pesquisa">Voltar à Pesquisa</a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    
    <script>
        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode;
            
            if (charCode >= 48 && charCode <= 57) {
                return true;
            }
            if (charCode <= 31) {
                 return true;
            }

            return false;
        }
    </script>
  </body>
</html>