<?php

$usuario=$_POST['usuario'];
$contra=$_POST['contra'];

try {
    require_once "conexion.php";
    $con=conectar();
    $sql="select * from usuarios where usuario='$usuario';";
    $resulset=mysqli_query($con, $sql);

    if (mysqli_affected_rows($con)>0) {
        
        $registro=mysqli_fetch_assoc($resulset);

        if($contra==$registro['contra']){
            session_start();
            $_SESSION['idUsuario']=$registro['id_usuario'];
            $_SESSION['nombre']=$registro['nombre']." ".$registro['apellido'];
            $_SESSION['usuario']=$registro['usuario'];
            $_SESSION['rol']=$registro['rol'];

            switch($_SESSION['rol']){
                case 1:
                    header("Location: admin.php");
                    break;
                case 2:
                    header("Location: empleado.php");
                    break;
                default:
                    echo "Rol inexistente";
                    exit();
                    break;
            }
        mysqli_close($con);


        }else{
            header("Location: index.php?noContra");
        }

    } else {
        header("Location: index.php?noUsu=$usuario");
    }
    
} catch (mysqli_sql_exception $e) {
    echo "Error: ";
    echo $e->getMessage();
    exit();
}
?>