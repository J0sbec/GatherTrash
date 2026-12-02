<?php
session_start();
//verifica si hay sesion iniciada, si no hay redirecciona al login.
if(!isset($_SESSION['username']) || !isset($_SESSION['password']) || !isset($_SESSION['correo'])){
    header("location: php/login.php");
    exit;
}
else{               //si si hay se queda en la pagina y guarda variables de secion
    $prin_username=$_SESSION['username'];
    $prin_password=$_SESSION['password'];
    $prin_correo=$_SESSION['correo'];
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta autor="Josbec">
    <title>GATHER TRASH</title>
    <link href="style.css" rel="stylesheet" type="text/css" />
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3052164340245376"
     crossorigin="anonymous"></script>
</head>

<body>
    <header>GATHER TRASH
        <div id="nomUsuario">Bienvenido <?php echo $prin_username;?></div>
    </header>
    <nav>
        <ul>
            <li><a class="navegacion" href="php/puntuaciones.php">Puntuaciones</a></li>
            <li><a class="navegacion" href="logica/salir.php">cerrar sesion</a></>
            </li>
        </ul>
    </nav>
    <section><canvas id="canvas" width="720" height="600"></canvas></section>

    <script src="script.js"></script>

</body>

</html>