<?php

require __DIR__ . '/config.php';

function h($valor){return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');}
$datos = ['nombre' => '','email' => '','taller' => '','turno'=>''];
$talleres = ['Fotografía', 'Robótica', 'Programación'];
$turnos = ['Mañana', 'Tarde'];
$errores = [];
$mensaje = '';

if(!empty($_SESSION['guardado'])){
	$mensaje = 'Inscripción guardada correctamente.';
	unset($_SESSION['guardado']);
}

try{
        $conexion = new PDO(
        'mysql:host=127.0.0.1;dbname=talleres_db;charset=utf8mb4',
        DB_USER, DB_PASSWORD,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false]    
        );
        $mensaje = 'Conexión a la base de datos establecida correctamente.';
	if ($_SERVER['REQUEST_METHOD'] === 'POST'){
		foreach ($datos as $campo => $valor){
			$entrada = $_POST[$campo] ?? '';
			$datos[$campo] = is_string($entrada) ? trim($entrada) : '';
		}
		if ($datos['nombre'] === '' || mb_strlen($datos['nombre'], 'UTF-8') > 100){
			$errores[] = 'Introduce un nombre de hasta 100 caracteres';
		}
		if (!in_array($datos['taller'],$talleres,true)) $errores[]='Selecciona un taller válido.';
		if (!in_array($datos['turno'],$turnos,true)) $errores[]='Selecciona un turno válido.';

		if (!$errores){
			$consulta = $conexion->prepare(
			'INSERT INTO inscripciones (nombre, email, taller, turno)
			 VALUES (:nombre, :email, :taller, :turno)'
			);
		}
		$consulta->execute($datos);
		$_SESSION['guardado'] = true;
		header('Location: paso04.php', true, 303);
		exit;
	}
	$consulta = $conexion->query(
	'SELECT id, nombre, taller, turno, fecha FROM inscripciones
	 ORDER BY fecha DESC, id DESC LIMIT 100'
	);
	$filas = $consulta->fetchAll();
} catch (PDOException $e){
        error_log($e->getMessage());
        http_response_code(500);
        $errores[] = 'No se ha podido acceder a la base de datos.';
}

?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Paso 2: Recibir y validar el formulario</title><link rel="stylesheet" href="style.css"></head><body>
<header><span>PRÁCTICA · PHP + MARIADB · PASO 02</span><h1>Recibir y validar el formulario</h1><p>Procesar datos enviados con POST sin guardarlos todavía.</p></header><main>
<nav aria-label="Pasos"><a href="paso01.php">01</a> · <a href="paso02.php">02</a> · <a href="paso03.php">03</a> · <a href="paso04.php">04</a> · <a href="paso05.php">05</a> · <a href="paso06.php">06</a> · <a href="paso07.php">07</a> · <a href="paso08.php">08</a> · <a href="index.html">Guía de pasos</a></nav>
<section class="panel" style="margin:20px 0"><h2>Tu trabajo en este paso</h2><ol><li>Copia la conexión y el tratamiento de errores del paso anterior.</li><li>Procesa el formulario únicamente si el método es POST.</li><li>Recoge nombre, email, taller y turno; comprueba que cada valor es una cadena antes de usar trim.</li><li>Valida campos obligatorios, nombre hasta 100 caracteres, correo válido hasta 190 caracteres y opciones permitidas.</li><li>Conserva los valores válidos en el formulario y muestra los errores junto a él.</li><li>Si todos los datos son válidos, muestra un mensaje de validación correcta. Todavía no ejecutes INSERT.</li></ol><p>Esta página es una plantilla: los botones y las tarjetas solo tendrán funcionalidad cuando escribas el PHP correspondiente.</p></section>
<aside class="aviso">Práctica pública: utiliza datos ficticios.</aside>
<section class="stats"><article><strong><!-- TODO: total Fotografía -->—</strong><span>Fotografía</span></article><article><strong><!-- TODO: total Robótica -->—</strong><span>Robótica</span></article><article><strong><!-- TODO: total Programación -->—</strong><span>Programación</span></article></section>
<div class="layout"><section class="panel"><span class="paso">GUARDAR DATOS</span><h2>Reserva tu plaza</h2>
<div id="mensajes" aria-live="polite">
<?php 	if ($mensaje): ?>
	<div class="ok" role="status"><?= h($mensaje) ?></div>
<?php endif; ?>
<?php   if($errores): ?>
	<div class="error" role="alert">
		<ul>
			<?php foreach ($errores as $error): ?>
				<li><?= h($error) ?> </li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endif; ?>	
</div>
<form method="post" action="paso02.php">
<!-- PASO 8: añade aquí un input hidden con el token CSRF generado por PHP. -->
<label for="nombre">Nombre y apellidos</label>
<input id="nombre" name="nombre" maxlength="100" required placeholder="Alex Ejemplo">
<label for="email">Correo electrónico</label>
<input id="email" name="email" type="email" maxlength="190" required placeholder="alex@example.com">
<label for="taller">Taller</label><select id="taller" name="taller" required><option value="">Selecciona un taller</option><option>Fotografía</option><option>Robótica</option><option>Programación</option></select>
<label for="turno">Turno</label><select id="turno" name="turno" required><option value="">Selecciona un turno</option><option>Mañana</option><option>Tarde</option></select>
<button type="submit">Guardar inscripción →</button></form></section><section class="panel"><span class="paso">CONSULTAR DATOS</span><h2>Inscripciones</h2>
<form method="get" action="paso02.php" class="filtros"><div><label for="buscar">Buscar por nombre</label><input id="buscar" name="nombre" placeholder="Nombre del participante"></div>
<div><label for="f-taller">Taller</label><select id="f-taller" name="taller"><option value="">Todos</option><option>Fotografía</option><option>Robótica</option><option>Programación</option></select></div>
<div><label for="f-turno">Turno</label><select id="f-turno" name="turno"><option value="">Todos</option><option>Mañana</option><option>Tarde</option></select></div>
<button type="submit">Filtrar</button><a href="paso02.php">Limpiar filtros</a></form>
<div class="tabla"><table><thead><tr><th>Participante</th><th>Taller</th><th>Turno</th><th>Fecha</th></tr></thead><tbody>
<?php /* TODO: sustituye la fila de plantilla por el bucle y el mensaje de lista vacía. */ ?>
<tr><td colspan="4" class="vacio">Zona reservada a los resultados de tu consulta.</td></tr>
</tbody></table></div></section></div>
<footer>Formulario → PHP → MariaDB → consulta → HTML</footer></main></body></html>
