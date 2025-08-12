
<?php
//rutinas para realizar conexion a la base de datos y consultar el usuario que esta logueado
session_start();
require_once("../../db/connection.php");
include("../../controller/validarSesion.php");
$db = new Database();
$con = $db->conectar();

$sql = $con -> prepare ("SELECT * FROM user, tip_user WHERE user = '".$_SESSION['usuario']."' AND user.id_tip_user = tip_user.id_tip_user");
$sql -> execute();
$usua = $sql -> fetch();

?>

<form method="POST">

    <tr>
        <td colspan='2' align="center"><?php echo $usua['nombres']?></td>
    </tr>
<tr><br>
    <td colspan='2' align="center">
    
    
        <input type="submit" value="Cerrar sesión" name="btncerrar" /></td>
        <input type="submit" formaction="index.php" value="Regresar" />
    </tr>
</form>

<?php 

if(isset($_POST['btncerrar']))
{
	session_destroy();

    header('location: ../../index.html');
}
	
?>

</div>

</div>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos.css">
    <title>Agregar Usuarios</title>
</head>
    <body onload="frm_guardar.tipu.focus()">
        <section class="title">
            <h1><?php echo $usua['tip_user']?> CONSULTAR USUARIOS</h1>
        </section>
        <table class="center" border="1">
            <form autocomplete="off" name="frm_consulta" method="GET">
                <tr class="tabla">
                    <td>&nbsp;</td>
                    <td>Document</td>
                    <td>Name</td>
                    <td>User</td>
                    <td>User Type</td>
                    <td>Action</td>
                    <td>&nbsp;</td>
                </tr> 
                
                <?php 
        		    $sql1 = $con->prepare ("SELECT * FROM user, tip_user 
                    WHERE user.id_tip_user = tip_user.id_tip_user ORDER BY cedula ASC");
		            $sql1->execute();
                    $resultado1 = $sql1->fetchAll(PDO::FETCH_ASSOC);
                    foreach($resultado1 as $resul) {        
                    
                ?>


                <tr>
                    <td>&nbsp;</td>
                    <td align="center">
                        <input name="placa" type="text" 
                        value="<?php echo $resul['cedula']?>" readonly="readonly" class="dates"  /></td>
                    <td align="center">
                        <input name="hor_ent" type="text" 
                        value="<?php echo $resul['nombres']?>" readonly="readonly" class="dates"/></td>
                    <td align="center">
                        <input name="fecha_ent" type="text" 
                        value="<?php echo $resul['user']?>" readonly="readonly" class="datesf"/></td>
                    <td align="center">
                        <input name="id_serv" type="text" 
                        value="<?php echo $resul['tip_user']?>" readonly="readonly" class="datesf"/></td>
                    <td>
                        <a href=""
                          onclick="window.open
                         ('update.php?id=<?php echo $resul['cedula'] ?>','','width= 700,height=500, toolbar=NO');
                         void(null);">ACTUALIZAR/BORRAR</a>
                    </td>
                    
                    
                </tr>
        <?php }?>
            </form>
        </table>
        
    </body>
</html>