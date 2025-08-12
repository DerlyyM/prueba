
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

<?php
//rutina para verificar si se pulso el boton guardar y realizar las validaciones e insersion de datos
if ((isset($_POST["btn_guardar"])) && ($_POST["btn_guardar"] == "g1")) 
{
   
    $usu = $_POST['doc'];
    $sql = $con -> prepare ("SELECT * FROM user WHERE cedula = '$usu'"); 	
	$sql -> execute();
	$fila = $sql -> fetchAll(PDO::FETCH_ASSOC);
	
	if($fila)
    {	
        echo '<script>alert (" El usuario ya existe ");</script>';
        echo '<script>window.location="user.php"</script>';
    }
    elseif ($_POST['doc'] == "" || $_POST['nom'] == "" || $_POST['user'] == "" || $_POST['passw'] == "" || $_POST['idusu'] == "" )
	{
                 echo '<script>alert (" Datos Vacios");</script>';
                 echo '<script>window.location="user.php"</script>';
	}	
	else
	{
    
        $docu = $_POST['doc'];
        $nom = $_POST['nom'];
        $usu = $_POST['user'];
        $pass = $_POST['passw'];
        $idtip = $_POST['idusu'];
        $insertSQL = $con->prepare("INSERT INTO user (cedula, nombres, user, password, id_tip_user) VALUES ('$docu', '$nom', '$usu', '$pass', '$idtip')");
        $insertSQL->execute();		
             echo '<script>alert (" Registro Exitoso ");</script>';
            echo '<script>window.location = "user.php"</script>';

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
            <h1><?php echo $usua['tip_user']?> AGREGAR USUARIOS</h1>
        </section>
        <table class="center" border="1">
            <form autocomplete="off" name="frm_guardar" method="POST">
                <tr>
                    <th colspan="2">Agregar Usuario</th>
                </tr>
                <tr>
                    <th><label>Documento</label></th>
                    <th><input type="text" name="doc" pattern="[0-9]{6,10}" placeholder="INGRESE DOCUMENTO"></th>
                </tr>
                <tr>
                    <th><label>Nombres</label></th>
                    <th><input style="text-transform:uppercase" type="text" pattern="[a-zA-Z]{3,30}" name="nom" placeholder="Ingrese Nombres"></th>
                </tr>
                <tr>
                    <th><label>Usuario</label></th>
                    <th><input style="text-transform:uppercase" type="text" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ().,$#\- ]{9,60}" name="user" placeholder="Ingrese Usuario"></th>
                </tr>
                <tr>
                    <th><label>Password</label></th>
                    <th><input type="password" name="passw" placeholder="Ingrese Password"></th>
                </tr>
                <tr>
                    <th><label>Tipo Usuario</label></th>
                    <th>
                        <select name="idusu">
                            <option value="">Seleccione uno...</option>

                                <?php
                                    //consulta para traer los datos de la tabla tipo de usuario
                                    $control = $con -> prepare ("SELECT * From tip_user ");
                                    $control -> execute();
                                    
                                    while ($fila = $control->fetch(PDO::FETCH_ASSOC)) 
                                    {
                                        echo "<option value=" . $fila['id_tip_user'] . ">" . $fila['tip_user'] .     "</option>";
                                    }
                                    ?>
                                ?>
                                
            </select>

                    </th>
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