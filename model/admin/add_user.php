
<?php
session_start();
require_once("../../db/connection.php");
include("../../controller/validarSesion.php");
$db = new Database();
$con = $db->conectar();

$sql = $con -> prepare ("SELECT * FROM user, tip_user WHERE user = '".$_SESSION['usuario']."' AND user.id_tip_user = tip_user.id_tip_user");
$sql -> execute();
$usua = $sql -> fetch();


?>

<?php
if ((isset($_POST["btn_guardar"])) && ($_POST["btn_guardar"] == "g1")) 
{
   
    $tipusu = $_POST['tipu'];
    $sql = $con -> prepare ("SELECT * FROM tip_user WHERE tip_user = '$tipusu'"); 	
	$sql -> execute();
	$fila = $sql -> fetch();
	
	if($fila)
    {	
        echo '<script>alert (" El usuario ya existe ");</script>';
        echo '<script>window.location="add_user.php"</script>';
    }
    elseif ($_POST['tipu']== "" )
	{
                 echo '<script>alert (" Datos Vacios");</script>';
                 echo '<script>window.location="add_user.php"</script>';
	}	
	else
	{
    
        $tipusu = $_POST['tipu'];
        $insertSQL = $con->prepare("INSERT INTO tip_user (tip_user) VALUES ('$tipusu')");
       $insertSQL->execute();	
             echo '<script>alert (" Registro Exitoso ");</script>';
            echo '<script>window.location = "add_user.php"</script>';

    }
   
}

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
            <h1><?php echo $usua['tip_user']?> AGREGAR TIPOS DE USUARIOS</h1>
        </section>
        <table class="center" border="1">
            <form autocomplete="off" name="frm_guardar" method="POST">
                <tr>
                    <th colspan="2">Tipos Usuario</th>
                </tr>
                <tr>
                    <th><label>Identificador</label></th>
                    <th><input type="text" placeholder="Id" readonly></th>
                </tr>
                <tr>
                    <th><label>Tipo Usuario</label></th>
                    <th><input style="text-transform:uppercase" type="text" name="tipu" placeholder="Tipo Usuario"></th>
                </tr>
                <tr>
                    <th colspan="2">&nbsp;</th>
                </tr>
                <tr>
                    <th colspan="2"><input type="submit" name="guardar" value="Guardar"></th>
                    <input type="hidden" name="btn_guardar" value="g1" />
                </tr>
            </form>
        </table>
        
    </body>
</html>