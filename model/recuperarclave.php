<?php
    require_once("../db/connection.php");
    $db = new Database();
    $con = $db->conectar();
    session_start();
    if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) 
    {
        $contra = $_POST['cont'];

        if ($_POST['cont']== "" || $_POST['conta']== "" )
            {
                        echo '<script>alert (" Datos Vacios no ingreso la Clave");</script>';
                        echo '<script>window.location="../validarcorreo.html"</script>';
            }
            else
            {
            
                $doc = $_SESSION['ced'];
                $insertSQL = $con->prepare ("UPDATE user SET password = '$contra' WHERE cedula = '$doc'");
                $insertSQL->execute();		
                echo '<script>alert (" Cambio de Contraseña Exitosa ");</script>';
                echo '<script>window.location="../index.html"</script>';                 

                

                    
            }
     }
?>
<?php
if($_GET["inicio"])
{
	
	$doc = $_GET["doc"];
    
    // esta linea me sirve para imprimir el valor que recibe la variable echo $doc;
	
	$sql = $con -> prepare ("SELECT * FROM user WHERE cedula='$doc'"); 	
	$sql -> execute();
	$fila = $sql -> fetch();

	if($fila)
    {		
		/// .
        $_SESSION['ced']=$fila['cedula'];

    ?>
        <html>
            <head>
                <link rel="stylesheet" href="../controller/css/style.css">
                <meta charset="utf-8">
            </head>
            <body>
                <div class="login-box">
                    <!--crea una caja imaginaria-->
                    <img src="../controller/image/logo.png" class="avatar" alt="Avatar Image">

                        <!--insertamos una imagen-->
    
                        <form  method="post"  name="form1" id="form1" autocomplete="off" >
                            <!--crea formularios-->
                            <label for="usuario">Nueva Contraseña</label>
                            <!-- etiqueta lo que se le muestra el usuario -->
                            <input type="text" name="cont" id="cont" placeholder="Nueva Clave" >
                            <label for="usuario">Confirme Contraseña</label>
                            <!-- etiqueta lo que se le muestra el usuario -->
                            <input type="text" name="conta" id="conta" placeholder="Confirme Clave">
                            <!-- Caja de texto donde el usuario digite texto -->
                            <input type="submit" name="inicio" id="inicio" value="cambiar" >
                            <input type="hidden" name="MM_update" value="form1" />
                            <a href="../index.html">Volver Pagina Principal</a>
                             <!--TAREA VALIDA QQUE LAS DOS CONTRASEÑAS SEAN IGUALES Y QUE SEA FUERTE-->
                        </form>
            </body>
        </html>
    <?php
    }  
   else
    {
    echo '<script>alert (" El documento no exite en la Base de Datos");</script>';
    echo '<script>window.location="../validarcorreo.html"</script>';
    }
}

?>