<?php
session_start();
require "conexion.php";
date_default_timezone_set("America/Argentina/Buenos_Aires");
$_SESSION['tinicio'] = date('d-m-Y H:i');

if(!isset($_SESSION['usuario'])|| $_SESSION['rol']!=2){
    echo "ACCESO NO AUTORIZADO<br>";
    echo "<a href=index.php><button>Iniciar Sesion</button></a>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empleado</title>
    <link href=estilo.css rel=stylesheet>
</head>
<body>
    <h1>Pagina de Empleado</h1>
    <h2>Bienvenido/a <?=$_SESSION['nombre']?></h2>
    <div class=admin>
    <ul>
        <li>
        <a href=?comentario><button>Enviar comentario</button></a>
        </li>
        <li>    
            <form method=get>
                <!-- generar la busqueda dependiendo de la opcion ingresada
                por el usuario, puede ser en la misma pag o en otra-->
                <input type=hidden name=buscar>
                <input type=text name=buscado required>
                
                <input type=radio name=op value=codigo required>Código
                <input type=radio name=op value=desc required>Descripción
                
                <input type=submit value=Buscar>
                
            </form>
        </li>
        <li>
            <a href=?mostrar><button>Lista de Productos</button></a>
        </li>
        <li>
            <?php echo "Sesion iniciado/a por ".$_SESSION['nombre'];?>
        </li>
        <li>
            <a href="logout.php"><button>Cerrar Sesion</button></a>
        </li>   
    </ul>
</div>
<?php
    if(isset($_GET['buscar'])) {
        $buscado=$_GET['buscado'];
        $opcion=$_GET['op'];
        switch ($opcion) {
            case 'codigo':
                if(is_numeric($buscado)){
                    $sql="select * from productos where id_producto = $buscado";
                    $op="codigo";
                }else{
                    echo "<br>$buscado no es un nùmero.";
                    exit();
                }
                break;
            case 'desc':
                    $sql="select * from productos where descripcion like '%$buscado%';";
                    $op="descripcion";
                break;
            default:
                echo "Error de busqueda";
                exit();
                break;
        }

        try {
            $con=conectar();
            $resulset=mysqli_query($con,$sql);
            if (mysqli_affected_rows($con)>0) {
                ?>
                <table border="1" class="table">
                    <caption>PRODUCTOS</caption>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Precio</th>
                        </tr>
                        <form method=post>
                        <?php
                        while($producto=mysqli_fetch_assoc($resulset)){
                        ?>
                        <tr>
                            <td><?=$producto['id_producto'];?></td>
                            <td><?=$producto['nombre'];?></td>
                            <td><?=$producto['descripcion'];?></td>
                            <td><?=$producto['precio'];?></td>
                        </tr>
                        <?php
                        }
                        ?> 
                </table>
                <?php
            } else {
                echo "<br>No se encontró $op de $buscado";
            }
            mysqli_close($con);

        } catch (mysqli_sql_exception $e) {
            echo "Fallo en la busqueda";
        }
    }
?>

<?php
    if(isset($_GET['mostrar'])){
        try {
            $con=conectar();
            $sql="select * from productos";
            $resulset=mysqli_query($con,$sql);
            if (mysqli_affected_rows($con)>0) {
                ?>
                <table border="1" class="table">
                <caption>PRODUCTOS</caption>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripcion</th>
                    <th>Precio</th>
                </tr>
                <?php
                while($registro=mysqli_fetch_assoc($resulset)){
                ?>
                <tr>
                    <td><?= $registro['id_producto'];?></td>
                    <td><?= $registro['nombre'];?></td>
                    <td><?= $registro['descripcion'];?></td>
                    <td><?= $registro['precio']."$";?></td>
                </tr>
                <?php
                }
                ?>
                </table>
                <?php
            } else {
                echo "No hay productos cargados";
            }
            
        } catch (mysqli_sql_exception $e) {
            echo "Error en conexion";
        }finally{
            mysqli_close($con);
        }
    }
?>
<?php
    if (isset($_GET['comentario'])) {
        ?>
        <form action="comentarios.php" method="post">
            
            <h3>Escribir Comentario:</h3>
            <textarea name=mensaje cols=50 rows=10 required placeholder="Ingrese su comentario"></textarea><br>
            <input type=submit value="Enviar Comentario">
        </form>
        
        <?php
        
    }
?>
</body>
</html>