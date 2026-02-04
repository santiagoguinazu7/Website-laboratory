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
						<h3>Listar Usuarios</h3>
						<br>

						<?php
						require_once 'conexion.php';
						$objConexion = new Conexion();
						$dbconn_lista = $objConexion->conectar();

					$result = pg_query($dbconn_lista, 'SELECT nick, nombre, apellido, email, direccion, genero, telefono FROM usuario ORDER BY apellido');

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
            				</tr>
        					</thead>
        					<tbody>"; 


				while ($line = pg_fetch_array($result, null, PGSQL_ASSOC)) {
    				echo "\t<tr>\n";
    				echo "\t\t<td>" . htmlspecialchars($line["nick"]) . "</td>\n";
    				echo "\t\t<td>" . htmlspecialchars($line["nombre"]) . "</td>\n";
    				echo "\t\t<td>" . htmlspecialchars($line["apellido"]) . "</td>\n";
    				echo "\t\t<td>" . htmlspecialchars($line["email"]) . "</td>\n";
    				echo "\t\t<td>" . htmlspecialchars($line["direccion"]) . "</td>\n";
    				echo "\t\t<td>" . htmlspecialchars($line["genero"]) . "</td>\n";
    				echo "\t\t<td>" . htmlspecialchars($line["telefono"]) . "</td>\n";
    				echo "\t</tr>\n";
				}

				echo "  </tbody>
    			</table>";

				$objConexion->cerrar();
				?>
					</div>
				</div>
			<div style="clear: both;">&nbsp;</div>
			</div>
			<!-- end #content -->
			<!-- end #sidebar -->
			<div style="clear: both;">&nbsp;</div>
		</div>
		<div class="container"><img src="images/img03.png" width="1000" height="40" alt="" />

		</div>
		<!-- end #page -->
	</div>
	<div id="footer-content"></div>
	<div id="footer">
		<p>Copyright (c) 2012 Sitename.com. All rights reserved. Design by <a href="http://www.freecsstemplates.org/" rel="nofollow">FreeCSSTemplates.org</a>.</p>
	</div>
	<!-- end #footer -->
</body>

</html>