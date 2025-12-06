<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <title>Sócios</title>
  </head>
  <body>
    <?php
        global $conn;

        if (isset($_SESSION['mensagem']) && !empty($_SESSION['mensagem'])) {
            mensagem($_SESSION['mensagem'][0], $_SESSION['mensagem'][1]);
            unset($_SESSION['mensagem']);
        }
        
        $pesquisa = filter_input(INPUT_POST, 'busca', FILTER_SANITIZE_SPECIAL_CHARS) ?? '';
        
        $sql = "SELECT * FROM socio WHERE nome LIKE CONCAT('%', ?, '%') OR id LIKE CONCAT('%', ?, '%') ORDER BY nome ASC";
        
        $stmt = mysqli_prepare($conn, $sql);
        $dados = false;

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ss", $pesquisa, $pesquisa);
            mysqli_stmt_execute($stmt);
            $dados = mysqli_stmt_get_result($stmt);
            mysqli_stmt_close($stmt);
        } else {
            mensagem("Erro na preparação da consulta: " . mysqli_error($conn), 'danger');
        }
    ?>
        
    <div class="container">
        <div class="row">
            <div class="col">
                <h2>Pesquisar Associados</h2>
                <nav class="navbar navbar-light bg-light">
                    <div class="container-fluid">
                        <form class="d-flex" action="../../index.php?p=pesquisa" method="POST">
                            <input class="form-control me-2" type="search" placeholder="Nome ou ID" aria-label="Search" name="busca" value="<?= htmlspecialchars($pesquisa) ?>">
                            <button class="btn btn-outline-success" type="submit">Pesquisar</button>
                        </form>
                    </div>
                </nav>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nome</th>
                            <th scope="col">Email</th>
                            <th scope="col">Data de Nascimento</th>
                            <th scope="col">CPF</th>
                            <th scope="col">Plano</th>
                            <th scope="col">Funções</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if ($dados && mysqli_num_rows($dados) > 0) {
                                while($linha = mysqli_fetch_assoc($dados)) {
                                    $nascimento_formatado = mostra_data($linha['nascimento']);

                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($linha['id']) . "</td>";
                                    echo "<td>" . htmlspecialchars($linha['nome']) . "</td>";
                                    echo "<td>" . htmlspecialchars($linha['email']) . "</td>";
                                    echo "<td>" . $nascimento_formatado . "</td>";
                                    echo "<td>" . htmlspecialchars($linha['cpf']) . "</td>";
                                    echo "<td>" . htmlspecialchars(ucfirst($linha['plano'])) . "</td>";
                                    echo "<td width=150px>
                                        <a href='../../index.php?p=cadastro_editar&id={$linha['id']}' class='btn btn-success btn-sm'>Editar</a>
                                        <a href='#' class='btn btn-danger btn-sm' data-bs-toggle='modal' data-bs-target='#confirma' onclick='pegar_dados({$linha['id']}, \"{$linha['nome']}\")'>Excluir</a>
                                    </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='7'>Nenhum resultado encontrado.</td></tr>";
                            }
                        ?>
                    </tbody>
                </table>

                <a class="btn btn-info" href="../../index.php?p=home">Voltar ao Início</a>
            </div>
        </div>
    </div>

    <div class="modal fade" id="confirma" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Confirmação de Exclusão</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form action="../../index.php?p=excluir" method="POST">
            <p>Deseja realmente excluir <b id="nome_exclusao">Nome pessoa</b>?</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <input type="hidden" name="nome" id="nome_exclusao_1" value="">
            <input type="hidden" name="id" id="id" value="">
            <input type="submit" class="btn btn-danger" value="Excluir">
            </form>
        </div>
        </div>
    </div>
    </div>

    <script type="text/javascript">
        function pegar_dados(id, nome){
            document.getElementById('nome_exclusao').innerHTML = nome;
            document.getElementById('nome_exclusao_1').value = nome;
            document.getElementById('id').value = id;
        }
    </script>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>