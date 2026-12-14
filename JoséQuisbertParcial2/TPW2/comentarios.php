<?php
    session_start();
    $msj=$_POST['mensaje'];
    $user=$_SESSION['usuario'];
    $cmn=fopen("comentarios.txt", "a+");
    date_default_timezone_set("America/Argentina/Buenos_Aires");
    $date=date("d-m-Y H:i");
    $comen="<h3 class='nombre-comentario'>$user</h3>";
    $comen.="<p>$msj</p><br>";
    $comen.="<small>Fecha y hora: $date</small>\r\n";

    if (fwrite($cmn, $comen)) {
        fclose($cmn);
        echo "Mensaje enviado";
        ?>
        <a href="empleado.php"><button>VOLVER</button></a>
        <?php
    }

?>