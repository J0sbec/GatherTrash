//variables para usar canvas
var canvas = document.getElementById("canvas");
var ctx = canvas.getContext("2d");
//declaracion de variables de la basura y basurero
var puntos = 0;
var vidas = 5;
var velBasura = 2;
var meta = 20;
var aumentoVel = 1;
//variables de la imagen de start al principio del juego
var start = new Image();
var startWidth = 300;
var startHeight = 300;
var startX = (canvas.width - startWidth) / 2;
var startY = (canvas.height - startHeight) / 2;
start.src = "imagenes/start.png";
//variables de la imagen del basurero que controlamos
var basurero = new Image();
var basureroWidth = 120;
var basureroHeight = 150;
var basureroX = 300;
var basureroY = (canvas.height - basureroHeight);
basurero.src = "imagenes/basurero.png";
//variable de arreglo para la creacion de las basuras
var basuras = [];

// variable que indica si el juego sigue en curso
var gameRunning = true;
//mandar la puntuacion al php
function finalizarJuego() {
    // crea una instancia de XMLHttpRequest

    var xhttp = new XMLHttpRequest();

    // define la función que se ejecutará cuando la respuesta del servidor esté lista
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            console.log("La puntuación se envió correctamente");
        }
    };

    // envía la puntuación al archivo PHP
    xhttp.open("POST", "logica/guardar_puntuacion.php", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("puntuacion=" + parseInt(puntos));
}
//dibuja la imagen de start
function dibujarStart() {
    ctx.drawImage(start, startX, startY, startWidth, startHeight);
}
//crea un objeto el cual es la basura
function crearBasura(src, width, height, x, y, velBasura) {
    var imagen = new Image();
    imagen.src = src;
    imagen.width = width;
    imagen.height = height;
    return {
        image: imagen,
        x: x,
        y: y,
        width: width,
        height: height,
        vel: velBasura
    };
}

start.onload = function () {
    dibujarStart();
}
//comensar el juego mediante el click con una funcion anonima
canvas.addEventListener("click", function () {
//remueve el listener click para que no se ejecute varias veces
    canvas.removeEventListener("click", arguments.callee);
//cantidad de basuras que se generaran
    for (var i = 0; i < 10; i++) {
        var basura = crearBasura("imagenes/basura.png", 72, 72, Math.floor(Math.random() * (canvas.width - 72)), -i * 100, velBasura);
        basuras.push(basura);
    }

    function dibujarBasurero() {
        ctx.drawImage(basurero, basureroX, basureroY, basureroWidth, basureroHeight)
    }
//funcion para que mientras el juego este activo, siga dibujando los basureros
    basurero.onload = function () {
        if (gameRunning) {
            dibujarBasurero();
        }
    }
//funcion para que el basurero siga a el mouse mientras el juego esta activo
    canvas.addEventListener('mousemove', function (event) {
        if (gameRunning) {
            var canvasRect = canvas.getBoundingClientRect();
            var mouseX = event.clientX - canvasRect.left;
            basureroX = mouseX - basureroWidth / 2;
            dibujarBasurero();
        }
    });

    function dibujarBasura() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
//dibujar los puntos que llevas y las vidas
        ctx.font = "20px Arial";
        ctx.fillStyle = "#000000";
        ctx.fillText("Puntos: " + puntos, canvas.width - 150, 30);

        ctx.font = "20px Arial";
        ctx.fillStyle = "#000000";
        ctx.fillText("vidas: " + vidas, canvas.width - 650, 30);
//siclo para ir generando y cargandi las primeras basuras
        for (var i = 0; i < basuras.length; i++) {
            var basura = basuras[i];

            ctx.drawImage(basura.image, basura.x, basura.y, basura.width, basura.height);
            dibujarBasurero();
//colision de las basiras con el basurero
            if (((basura.x + basura.width) > basureroX
                && basura.x < (basureroX + basureroWidth))
                && (basura.y + basura.height) > basureroY
                && basura.y < (basureroY + basureroHeight)) {
//al agarrar 1 basura se elimina y crea variables para que genere nuevas y asi no sea el mismo patron o parecido siempre
                basuras.splice(i, 1);

                var nuevaBasura = new Image();
                var nuevaBasuraWidth = 72;
                var nuevaBasuraHeight = 72;
                //funcion que genera las basuras aleatoriamente sobre el eje x
                var nuevaBasuraX = Math.floor(Math.random() * (canvas.width - nuevaBasuraWidth));
                var nuevaBasuraY = -i * 100;
                var nuevaVelocidad = velBasura;
                nuevaBasura.src = "imagenes/basura.png";
                basuras.push({
                    image: nuevaBasura,
                    x: nuevaBasuraX,
                    y: nuevaBasuraY,
                    width: nuevaBasuraWidth,
                    height: nuevaBasuraHeight,
                    vel: nuevaVelocidad
                });
                puntos = puntos + 1;
//si llegas a los puntos eta la velocidad de caida de las basuras aumentara y la metara se duplicara
                if (puntos == meta) {
                    aumentoVel += 0.5;
                    velBasura += aumentoVel;
                    meta *= 2;
//siclo para que todas las nievas basuras sigan con la velocidad aumentada
                    for (var j = 0; j < basuras.length; j++) {
                        basuras[j].vel = velBasura;
                    }
                }
            } else {
//colision si no recoges la basura y llega al suelo
                basura.y += basura.vel;
                if (basura.y + 70 > canvas.height) {
                    basura.y = -i * 100;
                    vidas = vidas - 1;
//si pierdes las vidas se limpia el canvas y se crea el mensaje de game over y la puntuacion y al pasar 5 segundos se 
//recarga la pagina
                    if (vidas === 0 || vidas < 0) {
                        ctx.clearRect(0, 0, canvas.width, canvas.height);

                        ctx.fillStyle = "#60c760";
                        ctx.fillRect((canvas.width / 4) - 30, canvas.height / 4, (canvas.width / 2) + 150, canvas.height / 2);

                        ctx.font = "50px Arial";
                        ctx.fillStyle = "#4d3e22";
                        ctx.fillText("Game Over", (canvas.width / 2) - 100, (canvas.height / 2) - 30);

                        ctx.font = "50px Arial";
                        ctx.fillStyle = "#4d3e22";
                        ctx.fillText("tu puntuacion fue " + puntos, (canvas.width / 2) - 180, (canvas.height / 2) + 50);
//declaracion que el juego termino
                        gameRunning = false;

                        finalizarJuego();

                        // Esperar 5 segundos (5000 milisegundos) antes de recargar la página
                        setTimeout(function () {
                            location.reload();
                        }, 5000);


                        return;
                    }
                }
            }
        }
//variable para la animacion
        requestID = requestAnimationFrame(dibujarBasura);
    }
//cuando cargan las basuras se ejecutan las pirmeras 10
    basuras[0].image.onload = function () {
        dibujarBasura();
    }

});