<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start(); // activo sesion para acceder a variable Session.

include("../recursos.php");

$email = $_POST['email'];
$passwordi = $_POST['password'];
$passwordr = $_POST['passwordr'];
$tipo_usuario = $_POST['tipo_usuario'];
$password_hash = password_hash($passwordi, PASSWORD_DEFAULT); // Hashear la contraseña

$usuarios->RegistrarUsuario($email,$password_hash,$tipo_usuario);

header("Location: ../index.php");

?>
