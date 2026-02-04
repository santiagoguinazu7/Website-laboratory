<!DOCTYPE html>
<!--
Design by Free CSS Templates
http://www.freecsstemplates.org
Released for free under a Creative Commons Attribution 2.5 License

Name       : Emerald 
Description: A two-column, fixed-width design with dark color scheme.
Version    : 1.0
Released   : 20120902

-->
<html>

<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<title>Laboratorio Programaci&oacute;n III</title>
	<link href='http://fonts.googleapis.com/css?family=Abel' rel='stylesheet' type='text/css'>
	<link href="style.css" rel="stylesheet" type="text/css" media="screen" />
</head>

<body>
	<div id="wrapper">
		<div id="header-wrapper" class="container">
			<div id="header" class="container">
				<div id="logo">
					<h1><a href="#">Usuarios</a></h1>
				</div>
				<div id="menu">
					<ul>
						<li class="current_page_item"><a href="index.php">Homepage</a></li>
						<li><a href="agregar.php">Nuevo</a></li>
						<li><a href="listar.php">Listar</a></li>
						<li><a href="borrar.php">eliminar</a></li>
					</ul>
				</div>
			</div>
			<div><img src="images/img03.png" width="1000" height="40" alt="" /></div>
		</div>
		<!-- end #header -->
		<div id="page">
			<div id="content">
				<div class="post">
					<h2>Sistema de Administraci&oacute;n de Usuarios</h2>
					<p class="meta"><span class="date"><?php echo date("d - m - Y"); ?></span></p>
					<div style="clear: both;">&nbsp;</div>
					<div class="entry">
						<h3>Borrar Usuario</h3>
						<br>
						<?php
						require_once 'conexion.php';
						$objConexion = new Conexion();
						$dbconn_lista = $objConexion->conectar();
						//Variables que sirve para manejar mensajes y errores
						$mensaje_borrado = "";
						$error_borrado = false;

						if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['borrar'])) 
							{
							$nick_a_borrar = htmlspecialchars($_POST['nick']);
							if (empty($nick_a_borrar)) {

								$mensaje_borrado = "Error: No se recibió el nick a borrar.";
								$error_borrado = true;
							} else {
								$dbconn = $objConexion->conectar();
								// Se busca un usuario con el nick ingresado en el formulario
								$result_delete = pg_query_params($dbconn, 'DELETE FROM usuario WHERE nick = $1', array($nick_a_borrar));

								if (pg_affected_rows($result_delete) > 0) {
									$mensaje_borrado = "Usuario '" . $nick_a_borrar . "' eliminado correctamente.";
									$error_borrado = false;
								} else {
									$mensaje_borrado = "Error: No se pudo eliminar el usuario '" . $nick_a_borrar . "' (quizás ya fue borrado).";
									$error_borrado = true;
								}
									$objConexion->cerrar();
							}

							$color = $error_borrado ? 'red' : 'green';
							echo "<p style='color: $color; font-weight: bold;'>$mensaje_borrado</p>";
						}
						?>

						<p>Seleccione un usuario de la lista para eliminarlo:</p>
						<?php
						
						require_once 'conexion.php';
						$objConexion = new Conexion();
						$dbconn_lista = $objConexion->conectar();
						// Se recuperan los usuarios 
						$result_lista = pg_query($dbconn_lista, 'SELECT nick, nombre, apellido, email, direccion, genero, telefono FROM usuario ORDER BY apellido');

						// Inicializo la tabla y la fila de encabezados
						echo "<table>
								<thead>
									<tr>
										<th>Nick</th>
										<th>Nombre</th>
										<th>Apellido</th>
										<th>Email</th>
										<th>Dirección</th>
                        				<th>Género</th>
                        				<th>Teléfono</th>
										<th>Acción</th> 
									</tr>
								</thead>
								<tbody>";
						// recupera cada usuario 
						while ($line = pg_fetch_array($result_lista, null, PGSQL_ASSOC)) { 
							echo "<tr>";
							echo "<td>" . htmlspecialchars($line["nick"]) . "</td>";
							echo "<td>" . htmlspecialchars($line["nombre"]) . "</td>";
							echo "<td>" . htmlspecialchars($line["apellido"]) . "</td>";
							echo "<td>" . htmlspecialchars($line["email"]) . "</td>";
							echo "<td>" . htmlspecialchars($line["direccion"]) . "</td>";
    						echo "<td>" . htmlspecialchars($line["genero"]) . "</td>";
    						echo "<td>" . htmlspecialchars($line["telefono"]) . "</td>";
							echo "<td>";
							// Envio los datos a esta misma pagina (borrar.php) por POST
							echo '<form method="post" action="borrar.php" style="margin:0;" onsubmit="return confirm(\'¿Estás seguro de que deseas eliminar este usuario?\');">';							// Campo oculto para enviar el 'nick'
							echo '<input type="hidden" name="nick" value="' . htmlspecialchars($line["nick"]) . '">';
							// Boton de envío
							echo '<input type="submit" name="borrar" value="Borrar">';
							echo '</form>';
							echo "</td>";
							echo "</tr>";
						}

						echo "  </tbody>
							</table>";

						$objConexion->cerrar();
						?>

					</div>
				<div style="clear: both;">&nbsp;</div>
			</div>
			<!-- end #content -->
			<!-- end #sidebar -->
			<div style="clear: both;">&nbsp;</div>
		</div>
		<div class="container"><img src="images/img03.png" width="1000" height="40" alt="" /></div>
		<!-- end #page -->
	</div>
	<div id="footer-content"></div>
	<div id="footer">
		<p>Copyright (c) 2012 Sitename.com. All rights reserved. Design by <a href="http://www.freecsstemplates.org/" rel="nofollow">FreeCSSTemplates.org</a>.</p>
	</div>
	<!-- end #footer -->
</body>

</html>