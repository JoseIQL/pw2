<?php
session_start();
require "conexion.php";
date_default_timezone_set("America/Argentina/Buenos_Aires");
$_SESSION['tinicio'] = date('d-m-Y H:i');

if(!isset($_SESSION['usuario'])|| $_SESSION['rol']!=1){             // PERMISOS PARA INGRESAR A LA PAGINA
    echo "ACCESO NO AUTORIZADO<br>";
    echo "<a href=index.php><button>Iniciar Sesion</button></a>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador</title>
    <link href=estilo.css rel=stylesheet>
</head>
<body>
    <h1>Pagina de Administrador</h1>
    <h2>Bienvenido/a <?=$_SESSION['nombre']?></h2>
    <div class=admin>
    <ul>
        <li>
        <a href=?leer><button>Ver comentarios</button></a>
        </li>
        <li>
            <a href=?altas><button>Ingresar Productos</button></a>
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
    if (isset($_GET['altas'])) {
        ?>
        <form method=post>
                <input type=hidden name=altaProducto>
                Nombre: <input type=text maxlength=30 name=nombre required><br>
                Descripcion: <input type=text maxlength=70 name=desc required><br>
                Precio: <input typr=number step=0.01 min=0 name=precio required><br>
                <input type=submit value="Cargar Producto">
            </form>
        <?php
    }

    if(isset($_POST['altaProducto'])){
        $nombre=$_POST['nombre'];
        $des=$_POST['desc'];
        $precio=$_POST['precio'];

        $sql="insert into productos (nombre, descripcion, precio) values
        ('$nombre', '$des', $precio);";

        try{
            $con=conectar();
            mysqli_query($con, $sql);
            if(mysqli_affected_rows($con)>0){
                echo "El producto $nombre fue cargado";
            }else{
                echo "No se pudo cargar el producto $nombre";
            }
        }catch(mysqli_sql_exception $e){
            echo "Hay un error, no se pudo cargar producto";
        }
    }
?>

<?php
    if (isset($_GET['buscar'])) {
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
                            <th>X</th>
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
                            <td><input type=radio name=cod value="<?= $producto['id_producto'];?>" required></td>
                        </tr>
                            <?php
                        }
                        ?>
                        <tr>
                            <th colspan=5>
                                <input type=submit value="Modificar" name=modificar formaction="?" >
                                <input type=submit value="Eliminar" name="eliminar" formaction="?" >
                            </th>
                        </tr>
                </table>
                <?php
            } else {
                echo "<br>No se encontró $op $buscado";
            }
            mysqli_close($con);

        } catch (mysqli_sql_exception $e) {
            echo "Fallo en la busqueda";
        }
    }

    if(isset($_POST['modificar'])){
        $codigo=$_POST['cod'];
        
        try{
            require_once "conexion.php";
            $con=conectar();
            $sql="select * from productos where id_producto=$codigo";
            $resultado=mysqli_query($con, $sql);
            if(mysqli_affected_rows($con)>0){
                $registro=mysqli_fetch_assoc($resultado);
                ?>
                <form method=post>
                    <input type=hidden name="codigo" value="<?=$registro['id_producto'];?>">
                    ID: <?=$registro['id_producto'];?><br>
                    Nombre: <input type=text maxlenght=30 name=nombre value="<?=$registro['nombre'];?>" required><br>
                    Descripcion: <input type=text maxlenght=70 name=descripcion value="<?=$registro['descripcion'];?>" required><br>
                    Precio: <input type=number name=precio min=0 step=0.01 value="<?=$registro['precio'];?>" required><br>
                    <input type=submit value="Guardar Cambios" name=guardarCambios>
                </form>
                <?php
            }else{
                echo "Error inesperado";
            }
        }catch(mysqli_sql_exception $e){
            echo "Fallo en la consulta";
        }
    }

    if(isset($_POST['guardarCambios'])){
        $codigo=$_POST['codigo'];
        $nombre=$_POST['nombre'];
        $desc=$_POST['descripcion'];
        $precio=$_POST['precio'];

        $sql="update productos set nombre='$nombre', descripcion='$desc', precio=$precio where id_producto=$codigo;";
        try{
            require_once "conexion.php";
            $con=conectar();
            mysqli_query($con, $sql);
            if(mysqli_affected_rows($con)>0){
                echo "El producto fue actualizado";
            }else{
                echo "No se hicieron cambios";
            }
            mysqli_close($con);
        }catch(mysqli_sql_exception $e){
            echo "Fallo en la consulta";
        }
    }

    if(isset($_POST['eliminar'])){
        $codigo=$_POST['cod'];
        
        $sql="delete from productos where id_producto=$codigo";
        try{
            require_once "conexion.php";
            $con=conectar();
            mysqli_query($con, $sql);
            if(mysqli_affected_rows($con)>0){
                echo "Se eliminò el producto";
            }else{
                echo "No se pudo eliminar el producto";
            }
            mysqli_close($con);
           }catch(mysqli_sql_exception $e){
                echo "error al borrar";
           }
    }
    
?>

<?php
    if(isset($_GET['mostrar'])) {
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
                    <td><?= $registro['precio'];?></td>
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
    if(isset($_GET['leer'])){
        $arch=fopen("comentarios.txt","r");
        $tamano=filesize("comentarios.txt");
        echo fread($arch,$tamano);
        fclose($arch);
    }
?>
</body>
</html>