<?php

session_start();
//variabkes de sesion
$prin_username=$_SESSION['username'];
$prin_password=$_SESSION['password'];
$prin_correo=$_SESSION['correo'];
//si no has iniciado secion te redirige al login
if(!isset($prin_username)&&!isset($prin_password)&&!isset($prin_correo)){

    header("location: php/login.php");

}

require "../logica/conexion.php";
?>
<!DOCTYPE html>
<html>

<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3052164340245376"
     crossorigin="anonymous"></script>
    <meta charset="utf-8">
    <title>space craft</title>
    <link href="../css/stylePuntuaciones.css" rel="stylesheet" type="text/css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>

<body>
    <header>GATHER TRASH
        <div id="puntuaciones">Puntuaciones</div>
    </header>
    <nav>
        <ul>
            <li><a class="navegacion" href="../index.php">inicio</a></li>
            <li><a class="navegacion" href="../logica/salir.php">cerrar sesion</a></>
            </li>
            <li>
                <div class="navegacion" onclick="exportToPdf()">Descargar PDF <br>de las puntuaciones</div>
            </li>
        </ul>
    </nav>
    <form><?php
    require "../logica/conexion.php";
    // Consulta a la base de datos para obtener las puntuaciones
$sql = "SELECT * FROM puntajes ORDER BY puntuacion DESC";
$result = $conexion->query($sql);

// Creación de la tabla de puntuaciones
if ($result->num_rows > 0) {
    echo "<table id='tablaPuntuaciones'>";
    echo "<tr><th>Posición</th><th>id del usuario</th><th>usuario</th><th>Puntos</th></tr>";
    $posicion = 1;//mientras las colunas sean igual que el reusltado arrojado se van a crear elementos de tabla
    while($row = $result->fetch_assoc()) {
      echo "<tr><td>".$posicion."</td><td>".$row["id_usuario"]."</td><td>".$row["username_usuario"]."</td><td>".$row["puntuacion"]."</td></tr>";
      $posicion++;
    }
    echo "</table>";
} else {
    echo "<h1>No hay puntuaciones</h1>";
}

// Cierre de la conexión a la base de datos
$conexion->close();?></form>

    <script>
    //descargar las puntuaciones en PDF
    function exportToPdf() {

        // Carga la biblioteca jsPDF
        $.getScript("https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js", function() {
            // Crea un objeto jsPDF
            var doc = new jsPDF();
            // Obtiene la tabla de puntuaciones y la convierte en un objeto HTML
            var table = document.getElementById("tablaPuntuaciones");
            var html = table.outerHTML;
            // Elimina las etiquetas de script y estilo del objeto HTML
            html = html.replace(/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/gi, '');
            html = html.replace(/<style\b[^<]*(?:(?!<\/style>)<[^<]*)*<\/style>/gi, '');
            // Genera el archivo PDF con la tabla de puntuaciones
            doc.fromHTML(html, 15, 15);
            doc.save("puntuaciones.pdf");
        });

    }
    </script>
</body>

</html>