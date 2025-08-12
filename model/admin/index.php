
<?php
    session_start();
    require_once("../../db/connection.php");
    include("../../controller/validarSesion.php");
    $db = new Database();
    $con = $db->conectar();





    echo $_SESSION['id_user'];


    $sql = $con->prepare ("SELECT * FROM user, tip_user 
                                  WHERE user.id_tip_user = tip_user.id_tip_user 
                                  AND user.cedula = '".$_SESSION['id_user']."'");
    $sql -> execute();
    $usua = $sql -> fetch();
    
    $usuario = $usua['tip_user'] ;
    $nombre = $usua['nombres'] ;
    $tipuser = $usua['user'];
    
?>
<form method="POST">
   <tr><br>
        <td colspan='2' align="center">
            <input type="submit" value="Cerrar sesión" name="btncerrar" />
        </td>
    </tr>
</form>
<?php 
if(isset($_POST['btncerrar']))
{
	session_destroy();
    header('location: ../../index.html');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos.css">
    <title>taller</title>
</head>
    <body>
        <section class="title">
            <h1>Bienvenido    <?php echo $usuario ?> <?php echo $nombre ?> <?php echo $tipuser ?></h1>
        </section>
    
        <nav class="navegacion">
           
            <ul class="menu wrapper" >
    
                <li class="first-item">
                    <a href="add_user.php">
                        <img src="img/analisis.png" alt="" class="imagen">
                        <span class="text-item">Agregar Tipo Usu</span>
                        <span class="down-item"></span>
                    </a>
                </li>
    
                <li>
                    <a href="user.php">
                        <img src="img/ejecucion.png" alt="" class="imagen">
                        <span class="text-item">Agregar Usuario</span>
                        <span class="down-item"></span>
                    </a>
                </li>
    
                <li>
                    <a href="user_view.php">
                        <img src="img/implementar.jpg" alt="" class="imagen">
                        <span class="text-item">CONSULTAS USUARIOS</span>
                        <span class="down-item"></span>
                    </a>
                </li>
    
                <li>
                    <a href="#">
                        <img src="img/planear.png" alt="" class="imagen">
                        <span class="text-item">OPCION 4</span>
                        <span class="down-item"></span>
                    </a>
                </li>
    
                <li>
                    <a href="#">
                        <img src="" alt="" class="imagen">
                        <span class="text-item">OPCION 5</span>
                        <span class="down-item"></span>
                    </a>
                </li>
    
                <li class="first-item">
                    <a href="#">
                        <img src="img/analisis.png" alt="" class="imagen">
                        <span class="text-item">OPCION 6</span>
                        <span class="down-item"></span>
                    </a>
                </li>
    
                <li>
                    <a href="#">
                        <img src="" alt="" class="imagen">
                        <span class="text-item">OPCION 7</span>
                        <span class="down-item"></span>
                    </a>
                </li>
    
                <li>
                    <a href="#">
                        <img src="" alt="" class="imagen">
                        <span class="text-item">OPCION 8</span>
                        <span class="down-item"></span>
                    </a>
                </li>
    
                <li>
                    <a href="#">
                        <img src="" alt="" class="imagen">
                        <span class="text-item">OPCION 9</span>
                        <span class="down-item"></span>
                    </a>
                </li>
    
                <li>
                    <a href="#">
                        <img src="" alt="" class="imagen">
                        <span class="text-item">OPCION 10</span>
                        <span class="down-item"></span>
                    </a>
                </li>

                <li>
                    <a href="#">
                        <img src="" alt="" class="imagen">
                        <span class="text-item">OPCION 11</span>
                        <span class="down-item"></span>
                    </a>
                </li>
                
            </ul>
            
        </nav>
    </body>
</html>