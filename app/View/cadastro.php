<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    $erros = $_SESSION['erros'] ?? [];
    $dados_preenchidos = $_SESSION['dados_preenchidos'] ?? [];

    unset($_SESSION['erros']);
    unset($_SESSION['dados_preenchidos']);

    function get_value($campo, $dados) {
        return htmlspecialchars($dados[$campo] ?? '');
    }

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <title>Cadastro</title>
  </head>
  <body>
    <div class="container">
        <div class="row">
            <div class="col">
                <h1>Cadastro</h1>
                
                <?php if (!empty($erros)): ?>
                    <?php
                        $mensagem_erro = "O cadastro não pôde ser realizado. Motivos: <ul>";
                        foreach ($erros as $erro) {
                            $mensagem_erro .= "<li>" . $erro . "</li>";
                        }
                        $mensagem_erro .= "</ul>";
                        
                        mensagem($mensagem_erro, 'danger');
                    ?>
                <?php endif; ?>

                <form action="../../index.php?p=cadastro_salvar" method="POST">
                    <div class="form-group">
                        <label for="nome">Nome completo *</label>
                        <input type="text" class="form-control" name="nome" required
                               value="<?= get_value('nome', $dados_preenchidos) ?>">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" name="email"
                               value="<?= get_value('email', $dados_preenchidos) ?>">
                    </div>
                    <div class="form-group">
                        <label for="telefone">Telefone</label>
                        <input type="tel" class="form-control" name="telefone"
                               value="<?= get_value('telefone', $dados_preenchidos) ?>"
                               inputmode="numeric" pattern="[0-9]*" onkeypress="return isNumberKey(event)">
                    </div>
                    <div class="form-group">
                        <label for="endereco">Endereço</label>
                        <input type="text" class="form-control" name="endereco"
                               value="<?= get_value('endereco', $dados_preenchidos) ?>">
                    </div>
                    <div class="form-group">
                        <label for="nascimento">Data de nascimento</label>
                        <input type="date" class="form-control" name="nascimento"
                               value="<?= get_value('nascimento', $dados_preenchidos) ?>">
                    </div>
                     <div class="form-group">
                        <label for="cpf">CPF</label>
                        <input type="text" class="form-control" name="cpf"
                               value="<?= get_value('cpf', $dados_preenchidos) ?>"
                               inputmode="numeric" pattern="[0-9]*" onkeypress="return isNumberKey(event)" required>
                    </div>
                    <div class="form-group">
                       <label for="plano">Planos:</label><br>
                            <select id="plano" name="plano">
                                <option value="individual" <?= get_value('plano', $dados_preenchidos) == 'individual' ? 'selected' : '' ?>>Individual</option>
                                <option value="familiar" <?= get_value('plano', $dados_preenchidos) == 'familiar' ? 'selected' : '' ?>>Familiar</option>
                            </select>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Cadastrar</button>
                    </div>
                </form>
                <a href="../../index.php?p=home">Voltar ao nício</a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    
    <script>
        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;
            return true;
        }
    </script>
  </body>
</html>