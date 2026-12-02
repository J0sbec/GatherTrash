<?php
// Conectar a la base de datos
include "conexion.php";
// Verificar si se envió el formulario de registro
if(isset($_POST)){
  // Recuperar los datos del formulario
  $username = mysqli_real_escape_string($conexion, $_POST['username']);
  $correo = mysqli_real_escape_string($conexion, $_POST['correo']);
  $password = mysqli_real_escape_string($conexion, $_POST['password']);

  // Verificar si el correo ya está registrado
  $sql = "SELECT id FROM usuarios WHERE correo = '$correo'";
  $result = mysqli_query($conexion, $sql);
  if(mysqli_num_rows($result) > 0){
    header("location: correoRepetido.php");
  } else {
    // Insertar los datos en la tabla
    $sql = "INSERT INTO usuarios (username, correo, password) VALUES ('$username', '$correo', '$password')";
    mysqli_query($conexion, $sql);
    header("location: registroExitoso.php");
  }
}
?>
