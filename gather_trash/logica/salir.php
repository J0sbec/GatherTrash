<?php
session_start();
//destruye tu sesion y te manda al login
session_destroy();

header("location: ../php/login.php");
?>