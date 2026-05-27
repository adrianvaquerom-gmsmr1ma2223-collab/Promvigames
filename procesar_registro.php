<?php
include "conexion.php";

$user = $_POST['user'];
$email = $_POST['email'];
$pass = $_POST['pass'];

$sql_check = "SELECT * FROM usuarios WHERE email='$email'";
$result = $conexion->query($sql_check);

if ($result->num_rows > 0) {
    echo "Este correo ya está registrado";
    exit();
}

$hash = password_hash($pass, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nombre, email, password_hash)
        VALUES ('$user', '$email', '$hash')";

if ($conexion->query($sql)) {
    header("Location: login.php");
} else {
    echo "Error: " . $conexion->error;
}
?>