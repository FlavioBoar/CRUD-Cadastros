<?php
    global $conn;

    function exibir_historico($conn) {
        $sql = "SELECT data_acao, mensagem FROM historico_log ORDER BY data_acao DESC";
        $resultado = mysqli_query($conn, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            echo '<table class="table table-striped">';
            echo '<thead><tr><th>Data/Hora</th><th>Ação Realizada</th></tr></thead>';
            echo '<tbody>';
            
            while ($linha = mysqli_fetch_assoc($resultado)) {
                $data_formatada = mostra_data($linha['data_acao']);
                echo '<tr>';
                echo "<td>{$data_formatada}</td>";
                echo "<td>" . htmlspecialchars($linha['mensagem']) . "</td>";
                echo '</tr>';
            }
            
            echo '</tbody>';
            echo '</table>';
        } else {
            mensagem("Nenhum registro de histórico encontrado.", 'info');
        }
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Histórico de Modificações</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    </head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col">
                <h1>📜 Histórico de Modificações do Sistema</h1>
                <hr>
                <?php exibir_historico($conn); ?>
                <a class="btn btn-primary mt-3" href="../../index.php?p=home">Voltar ao Início</a>
            </div>
        </div>
    </div>
</body>
</html>