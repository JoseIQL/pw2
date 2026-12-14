<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .b-inicio{
            background-color:#808080;
            
        }
    </style>
</head>
<body class="b-inicio">
    <h1>Iniciar sesión</h1>
    <form method="post" action="login.php">
        Usuario: <input type="text" name="usuario" maxlength="30" required><br>
        Contraseña: <input type="password" name="contra" maxlength="30" minlegth="7" required><br>
        <input type="submit" value="Ingresar">
        
    </form>
    <?php
    if(isset($_GET['noUsu'])){
        echo "No existe el usuario ".$_GET['noUsu'];
    }
    if(isset($_GET['noContra'])){
        echo "La contraseña es incorrecta.";
    }
    ?>
</body>
</html>