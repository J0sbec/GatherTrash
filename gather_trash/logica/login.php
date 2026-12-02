<?php
session_start();

require "conexion.php";

// Verificar si se envió el formulario de inicio de sesión
if(isset($_POST)){
  // Recuperar los datos del formulario
$username = mysqli_real_escape_string($conexion, $_POST['username']);
$password = mysqli_real_escape_string($conexion, $_POST['password']);
$correo = mysqli_real_escape_string($conexion, $_POST['correo']);

// Encriptar la contraseña ingresada
$password_encriptada = hash('sha256', $password);

// Verificar si el usuario, correo y contraseña encriptada son correctos
$consulta = "SELECT id FROM usuarios WHERE username = '$username' AND correo = '$correo' AND password = '$password_encriptada'";
$result = mysqli_query($conexion, $consulta);

if(mysqli_num_rows($result) > 0){
  // El inicio de sesión es exitoso
  $_SESSION['username']=$username;
  $_SESSION['password']=$password_encriptada;
  $_SESSION['correo']=$correo;
  
  header("location: ../index.php");
} else {
  // La combinación de usuario, correo y contraseña es incorrecta
  header("location: CorContraMal.php");
}
  } else {
    // Usuario o correo incorrectos
    header("location: CorContraMal.php");
  }
?>