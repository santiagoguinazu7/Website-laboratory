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
                    <h3>Nuevo Usuario</h3>
                    <br>

                     <?php
                    // creo estas variables para manejar mensajes y errores
                    $mensaje = "";
                    $error = false;


                    if ($_SERVER["REQUEST_METHOD"] == "POST") 
                    {
                        // Uso el metodo trim() para quitar espacios en blanco al inicio y final
                        $nombre = trim($_POST['nombre']);
                        $apellido = trim($_POST['apellido']);
                        $nick = trim($_POST['nick']);
                        $email = trim($_POST['email']);
                        $direccion = trim($_POST['direccion']);
                        $telefono = trim($_POST['telefono']);
                        // Uso el metodo isset() para el radio button, por si no se selecciona
                        $genero = isset($_POST['genero']) ? trim($_POST['genero']) : '';

                          //  Valido que todos los campos tengan algo
                        if (empty($nombre) || empty($apellido) || empty($nick) || empty($email) || empty($direccion) || empty($telefono) || empty($genero)) {
                            $mensaje = "Error: Todos los campos son obligatorios.";
                            $error = true;
                        }

                        if (!$error) 
                        {
                               require_once 'conexion.php';
					    	 $objConexion = new Conexion();
						     $dbconn_lista = $objConexion->conectar();
                                // verifico  que el nick sea unico
                            $result_check = pg_query_params($dbconn_lista, 'SELECT * FROM usuario WHERE nick = $1', array($nick));

                            if (pg_num_rows($result_check) > 0) {
                                $mensaje = "Error: El nick '$nick' ya existe. Por favor, elija otro.";
                                $error = true;
                            } else 
                            {
                                $array_insert = array($nombre, $apellido, $nick, $email, $direccion, $telefono, $genero);
                                $sql_insert = 'INSERT INTO usuario(nombre, apellido, nick, email, direccion, telefono, genero) values ($1, $2, $3, $4, $5, $6, $7);';
                                $result_insert = pg_query_params($dbconn_lista, $sql_insert, $array_insert);

                                if ($result_insert)
                                {
                                    $mensaje = "¡Usuario '$nick' agregado exitosamente!";
                                    $error = false; // Éxito
                                } else
                                    {
                                    $mensaje = "Error al guardar en la base de datos: " . pg_last_error($dbconn);
                                    $error = true;
                                    }
                            }
                                // se cierra la conexión a la base de datos
                                $objConexion->cerrar();
                          }
                        }
                       ?>

                        <?php
                        // se muestra el mensaje de exito o error si existe
                        if (!empty($mensaje)) {
                            $color = $error ? 'red' : 'green';
                            echo "<p style='color: $color; font-weight: bold;'>$mensaje</p>";
                        }
                         ?>
                        <form action="agregar.php" method="post">
                            <p>Nombre: <input type="text" name="nombre" required></p>
                            <p>Apellido: <input type="text" name="apellido" required></p>
                            <p>Nick: <input type="text" name="nick" required></p>
                            <p>E-mail: <input type="email" name="email" required></p>
                            <p>Dirección: <input type="text" name="direccion" required></p>
                            <p>Teléfono: <input type="text" name="telefono" required></p>
                            <p>Género (Sexo): 
                                <input type="radio" name="genero" value="Masculino" required> Masculino
                                <input type="radio" name="genero" value="Femenino"> Femenino
                                <input type="radio" name="genero" value="Otro"> Otro
                            </p>
                            <p><input type="submit" value="Agregar Usuario"></p>
                        </form>

                    </div>
				</div>
				<div style="clear: both;">&nbsp;</div>
			</div>
			<div style="clear: both;">&nbsp;</div>
		</div>
		<div class="container"><img src="images/img03.png" width="1000" height="40" alt="" /></div>
	</div>
	<div id="footer-content"></div>
	<div id="footer">
		<p>Copyright (c) 2012 Sitename.com. All rights reserved. Design by <a href="http://www.freecsstemplates.org/" rel="nofollow">FreeCSSTemplates.org</a>.</p>
	</div>
</body>

</html>