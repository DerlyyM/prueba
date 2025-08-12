<?php
	require_once("../db/connection.php");
	$db = new Database();
	$con = $db->conectar();
	session_start();
	
if($_POST["inicio"])
{
	// recibir el usuario y la contraseña del formulario de inicio de sesion
	$usuario = $_POST["usuario"];

	// convertimos la contraseña ingresada en caracteres especiales para poderlo comparar con la encriptada
	$clave = htmlentities(addslashes($_POST['clave']));
	
	/// consultamos el usuario segun el usuario y la clave
	$sql = $con -> prepare ("	SELECT * FROM user WHERE user = '$usuario' "); 
	$sql -> execute();
	$fila = $sql -> fetch();

	// si encontro alguno usuario en la base de datos y si las contraseñas coniciden se crean las sesiones de usuario
	
	if(password_verify($clave, $fila['password']))
	{
		$_SESSION['id_user'] = $fila['cedula']; 
		$_SESSION['nombres'] = $fila['nombres']; 
		$_SESSION['usuario'] = $fila['user'];

		$_SESSION['tipo'] = $fila['id_tip_user'];

		
		   if($_SESSION['tipo'] == 1){
			header("Location: /prueba_pdo/model/admin/index.php"); 
			exit();
		   }

		   if($_SESSION['tipo'] == 2){
			header("Location: ../model/funcionario/index.php"); 
			exit();
		   }
		   if($_SESSION['tipo'] == 10){
			header("Location: ../model/aprendiz/index.php"); 
			exit();
		   }
	}
	else
	{
		/// si el usuario y la clave son incorrectas lo lleva a la pagina de inio y se muestra un mensaje
		
		header("Location: ../errorlog.html"); 
		
		exit();
	}

}
?>