<?php
// login.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

include("../recursos.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
       
   
    $query = $baseDatos->ejecutarQuery("SELECT id_usuario, password_hash FROM usuarios WHERE usuario = '". $email. "'");    

    if (count($query) === 1) {
        $usuario = $query[0];
        // Verificar contraseña
        if (password_verify($password, $usuario["password_hash"])) {
            $_SESSION["usuario_id"] = $usuario["id_usuario"];
            $_SESSION["usuario_email"] = $email;
            header("Location: ../home_alumno.php");
        } else {
            header("Location: ../index.php?error=Contraseña incorrecta.");
        }
    } else {

        header("Location: ../index.php?error=Usuario no encontrado.");
    }
        
        return $query;
    }

?>


