
<?php
session_start();
require_once("../../db/connection.php");
include("../../controller/validarSesion.php");
$db = new Database();
$con = $db->conectar();

$sql = $con -> prepare ("SELECT * FROM user, tip_user 
WHERE user.id_tip_user = tip_user.id_tip_user AND user.cedula = '".$_GET['id']."'");
$sql -> execute();
$usua = $sql -> fetch();

?>
<?php
if(isset($_POST["update"]))
{
   $doc = $_POST['doc'];
   $nom = $_POST['name'];
   $us = $_POST['user'];
   $pas = $_POST['pass'];
   $idusu = $_POST['idusu'];
   $pass_actu=password_hash($pas,PASSWORD_DEFAULT,array("pass"=>12));
   $insertSQL = $con->prepare ("UPDATE user SET nombres = '$nom', user = '$us', 
   password = '$pass_actu', id_tip_user = '$idusu' WHERE cedula = '".$_GET['id']."'");
   $insertSQL->execute();		
   echo '<script>alert (" Actualización Exitosa ");</script>';

   
}
elseif (isset($_POST["delete"])) 
{
    

    $insertSQL = $con->prepare ("DELETE FROM user WHERE cedula = '".$_GET['id']."'");
    $insertSQL->execute();		
    echo '<script>alert (" Registro Eliminado Exitosamente ");</script>';
}


?>
<!DOCTYPE html>
<html lang="en">
<script> 
function centrar() { 
    iz=(screen.width-document.body.clientWidth) / 2; 
    de=(screen.height-document.body.clientHeight) / 2; 
    moveTo(iz,de); 
}     
</script>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar datos</title>
</head>

<body onload="centrar();">

       
        <table class="center">
            <form autocomplete="off" name="frm_consulta" method="POST">
                <tr>
                    <td>Document</td>
                    <td><input name="doc" value="<?php echo $usua['cedula']?>" readonly> </td>
               
                <tr>
                    <td>Name</td>
                    <td><input name="name" value="<?php echo $usua['nombres']?>" > </td>
                </tr>
                    <td>User</td>
                    <td><input name="user" value="<?php echo $usua['user']?>" > </td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td><input type="password" name="pass" value="<?php echo $usua['password']?>" > </td>
                </tr>
                <tr>
                    <td>User Type</td>
                    <td>
                        <select name="idusu">
                                <option value="<?php echo($usua['id_tip_user'])?>"><?php echo($usua['tip_user'])?></option>
                                    <?php

                                        $control = $con -> prepare ("SELECT * From tip_user ");
                                        $control -> execute();
                                        
                                        while ($fila = $control->fetch(PDO::FETCH_ASSOC)) 
                                        {
                                            echo "<option value=" . $fila['id_tip_user'] . ">" . $fila['tip_user'] .     "</option>";
                                        }
                
                                    
                                    ?>
                        </select>    
                    </td>
                </tr> 
                <tr>
                    <td colspan="2">&nbsp;</td>
                </tr>
                    <td><input type="submit" name="update" value="ACTUALIZAR"></td>
                    

                    <td><input type="submit" name="delete" value="Delete"></td>
                    
                    
                </tr>
        
            </form>
        </table>
</body>
</html>