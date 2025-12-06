<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    $_SESSION = array();
    
    session_destroy();
    
    header("location: ../../index.php?p=login");
    exit;
?>