<?php
session_start();

$archivo=fopen("datos.txt", "a+");
date_default_timezone_set("America/Argentina/Buenos_Aires");
$cerrarSesion=date("d-m-Y H:i");
$inicioSesion=$_SESSION['tinicio'];
$diferencia= strtotime($cerrarSesion) - strtotime($inicioSesion);
$minutos= $diferencia / 60;
$usuario=$_SESSION['usuario'];
$id=$_SESSION['idUsuario'];

$texto= "$inicioSesion - $usuario - ID: $id - Minutos conectado: $minutos\n";
if (fwrite($archivo, $texto)) {
    fclose($archivo);
}

echo "Hasta luego ".$_SESSION['nombre']." !!";

session_unset();
session_destroy();

echo "<br>Sesion cerrada";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>
    <link href=estilo.css rel=stylesheet>
</head>
<body>
    <br>
    <br>
    <a href=index.php><button>Volver a Iniciar Sesion</button></a>
</body>
</html>