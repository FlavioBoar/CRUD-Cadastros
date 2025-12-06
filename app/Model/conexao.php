<?php    
    $server = "localhost";
    $user = "root";
    $pass = "";
    $bd = "bd";

    $conn = mysqli_connect($server, $user, $pass, $bd);
    
    function mostra_data($data) {
        
        $partes = explode(' ', $data);
        $data_sem_hora = $partes[0]; 
        $d = explode('-', $data_sem_hora); 
        
        $escreve = $d[2] . "/" . $d[1] . "/" . $d[0];
        
        return $escreve;
    }
    
    function registrar_log($conn, $mensagem) {
        
        $sql = "INSERT INTO historico_log (mensagem) VALUES (?)";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $param_mensagem);
            $param_mensagem = $mensagem;
            
            mysqli_stmt_execute($stmt); 
            mysqli_stmt_close($stmt);
        }
    }
?>