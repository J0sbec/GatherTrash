<?php
session_start();

require "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nombre_usuario=$_SESSION['username'];
  // Recuperar la puntuación del parámetro POST
  $puntuacion = intval($_POST["puntuacion"]);


  echo 'tu puntuacion fue puntuacion' . $puntuacion;

  $sql = "SELECT id FROM usuarios WHERE username='$nombre_usuario'";
  $resultado = $conexion->query($sql);

  if ($resultado->num_rows > 0) {
    // Si el usuario existe, guardar la puntuación en la tabla de puntajes
    $fila = $resultado->fetch_assoc();
    $id_usuario = $fila["id"];

    // Verificar si el usuario ya tiene una puntuación registrada
    $sql = "SELECT puntuacion FROM puntajes WHERE id_usuario='$id_usuario'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {
      // Si el usuario ya tiene una puntuación, comparar y actualizar si es necesario
      $fila = $resultado->fetch_assoc();
      $puntuacion_anterior = $fila["puntuacion"];

      if ($puntuacion > $puntuacion_anterior) {
        // Si la nueva puntuación es mayor que la anterior, actualizar la tabla de puntajes
        $sql = "UPDATE puntajes SET puntuacion='$puntuacion' WHERE id_usuario='$id_usuario'";
        if ($conexion->query($sql) === TRUE) {
          echo "La puntuación se ha actualizado correctamente.";
        } else {
          echo "Error al actualizar la puntuación: " . $conexion->error;
        }
      } else {
        // Si la nueva puntuación no es mayor que la anterior, no hacer nada
        echo "La puntuación no ha sido actualizada porque es menor o igual a la anterior.";
      }
    } else {
      // Si el usuario no tiene una puntuación registrada, insertar una nueva en la tabla de puntajes
      $sql = "INSERT INTO puntajes (puntuacion, id_usuario, username_usuario) VALUES ('$puntuacion', '$id_usuario', '$nombre_usuario')";
      if ($conexion->query($sql) === TRUE) {
        echo "La puntuación se ha guardado correctamente.";
      } else {
        echo "Error al guardar la puntuación: " . $conexion->error;
      }
    }
  } else {
    // Si el usuario no existe, mostrar un mensaje de error
    echo "El usuario '$nombre_usuario' no existe.";
  }

  // Cerrar la conexión
  $conexion->close();
}
?>
