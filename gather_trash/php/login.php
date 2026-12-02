<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <link href="../css/styleSecion.css" rel="stylesheet" type="text/css" />
</head>

<body>
    <header>REGISTRARSE E INICIAR SESION
        <div class="navegacion">Bienvenido</div>
    </header>
    <!--formulario de el registro-->
    <form action="../logica/register.php" method="post">
        <h1>Registro</h1>
        <label for="username">Nombre de usuario:</label>
        <input type="text" id="username" name="username" required>
        <br>
        <label for="correo">correo:</label>
        <input type="email" id="correo" name="correo" required>
        <br>
        <label for="password">Contraseña: (minimo 8 caracteres)</label>

        <div class="input-group">
            <input type="password" id="password" name="password" required minlength="8" Class="form-control">
            <div class="input-group-append"> <span class="input-group-text">
                    <input ID="ShowPassword" type="checkbox" />
                </span> </div>
        </div>
        <br>
        <input type="submit" value="Registrarse">
    </form>
    <!--formulario de el inicio de sesion-->
    <form action="../logica/login.php" method="post">
        <h1>Iniciar Sesion</h1>
        <label for="username">Nombre de usuario:</label>
        <input type="text" id="username" name="username" required>
        <br>
        <label for="correo">correo:</label>
        <input type="email" id="correo" name="correo" required>
        <br>
        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required minlength="8" Class="form-control">
        <input type="submit" value="Iniciar sesión">
    </form>


    <script type="text/javascript">
    //funciones de ajax y bootstrap para hacer un checbox que muestre la contraseña
    function mostrarPassword() {
        var cambio = document.getElementById("password");
        if (cambio.type == "password") {
            cambio.type = "text";
            $('.icon').removeClass('fa fa-eye-slash').addClass('fa fa-eye');
        } else {
            cambio.type = "password";
            $('.icon').removeClass('fa fa-eye').addClass('fa fa-eye-slash');
        }
    }

    $(document).ready(function() {
        //CheckBox mostrar contraseña
        $('#ShowPassword').click(function() {
            $('#password').attr('type', $(this).is(':checked') ? 'text' : 'password');
        });
    });
    </script>
</body>

</html>