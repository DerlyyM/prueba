<?php
    //  este codigo sirve para conectar mi base de datos
    require_once("db/connection.php");
    $db = new Database();
    $con = $db->conectar();
	session_start();
?>

<?php
//  este codigo sirve para escuchar el evento del boton guardar
    if (isset($_POST["validar"]))
    {
        $cedula=    $_POST['doc'];
        $nombre=    $_POST['nom'];
        $usuario=   $_POST['user'];
        $clave=     $_POST['pass'];
        $idusu=     $_POST['idusu'];

        $sql = $con -> prepare ("SELECT * FROM user 
                              WHERE cedula='$cedula' or user='$usuario'"); 	
	    $sql -> execute();
	    $fila = $sql -> fetchAll(PDO::FETCH_ASSOC);
       if ($fila) {
           echo '<script>alert ("DOCUMENTO O USUARIO EXISTEN //CAMBIELOS//");</script>';
           echo '<script>window.location="index.html"</script>';
       }
       else   
        if ($cedula=="" || $nombre=="" || $usuario=="" || 
        $clave=="" || $idusu=="")
        {
            echo '<script>alert ("EXISTEN DATOS VACIOS");</script>';
           echo '<script>window.location="index.html"</script>';
        }

        else
        {
            // Actividad para los aprendices que es password_hash y para que sirve
            $pass_cifrado=password_hash($clave,PASSWORD_DEFAULT,array("pass"=>12));

            $insertSQL = $con->prepare("INSERT INTO 
                user(cedula,nombres,user,password,id_tip_user) 
                VALUES('$cedula','$nombre','$usuario','$pass_cifrado','$idusu')");
            $insertSQL->execute();		
            echo '<script>alert (" Registro Exitoso ");</script>';
            echo '<script>window.location = "index.html"</script>';

        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="controller/css/style.css">
    <title>Document</title>
</head>
<body>
    <div class="login-box">
        <img src="controller/image/logo1.png" class="avatar" alt="Imagen Avar">
               
        <form method="POST" name="formreg" autocomplete="off">
            <label for="usuario"> REGISTRO DE USUARIOS </label> 
            
            <input type="number" name="doc" placeholder="Documento Identidad" >
           
            <input type="text" name="nom" placeholder="Ingrese Nombres Completos" >
            
            <input type="text" name="user" placeholder="Ingrese un Usuario" >
            
            <input type="password" name="pass" placeholder="Ingrese Contraseña" >
            
            <!-- traigo los registros de la tabla tipo de usuario   -->

            <select name="idusu">
                <option value="">Seleccione Tipo Usuario</option>
                    <?php
                        $control = $con -> prepare ("SELECT * From tip_user ");
                        $control -> execute();
                        
                        while ($fila = $control->fetch(PDO::FETCH_ASSOC)) 
                        {
                            echo "<option value=" . $fila['id_tip_user'] . ">" . $fila['tip_user'] .     "</option>";
                        }
               
               ?>
            </select>
            <br><br>

            <input type="submit" name="validar" value="Registrarme">
            <input type="hidden" name="MM_insert" value="formreg">
        </form>


    
    </div>
</body>
</html>