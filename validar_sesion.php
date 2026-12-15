<?php
    session_start(); 
    if(empty($_SESSION["usuario_id"])){
        header("Location: index.php?error=Por favor inicie sesion");
    }
?>