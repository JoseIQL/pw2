<?php

function conectar(){

    $serv="localhost";
    $usr="root";
    $pss="";
    $bd="joseQuisbertGuia2";
    //el nombre de la base de datos debe ser nombreApellidoGuia2 ej: juanPerezGuia2
    //No olvidar adjuntar el archivo SQL con el codigo de creación original (NO EXPORTAR)
    $c=mysqli_connect($serv, $usr, $pss, $bd);
    return $c;
}

?>