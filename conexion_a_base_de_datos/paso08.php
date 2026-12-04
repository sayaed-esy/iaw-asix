<?php 
session_start(); 
//require __DIR__ . '/config.php';
require '/opt/lampp/etc/practica-talleres-config.php';
function h($valor) { return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8'); }
$datos = ['nombre' => '', 'email' => '', 'taller' => '', 'turno' => '']; 
$talleres = ['Fotografía', 'Robótica', 'Programación']; 
$turnos = ['Mañana', 'Tarde']; 
$errores = []; 
$mensaje = ''; 
$filas = []; 
$busqueda = ''; 
$taller = ''; 
$turno = '';
// El paso 07 añade un array para guardar el total de inscripciones de cada taller.
$totales = [];

$_SESSION['crsf'] ??= bin2hex(random_bytes(32));
if (!empty($_SESSION['guardado'])) {
    $mensaje = 'Inscripción guardada correctamente.';
    unset($_SESSION['guardado']);
}
try {
    $conexion = new PDO(         
        'mysql:host=127.0.0.1;dbname=talleres_db;charset=utf8mb4',         
        DB_USER, DB_PASSWORD,         
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,          
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,          
         PDO::ATTR_EMULATE_PREPARES => false]
    );
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {         
        foreach ($datos as $campo => $valor) {             
            $entrada = $_POST[$campo] ?? '';             
            $datos[$campo] = is_string($entrada) ? trim($entrada) : '';
        }
        if ($datos['nombre'] === '' || mb_strlen($datos['nombre'], 'UTF-8') > 100) {             
            $errores[] = 'Introduce un nombre de hasta 100 caracteres.';
        }
        if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL) || strlen($datos['email']) > 190) {
            $errores[] = 'Introduce un correo válido de hasta 190 caracteres.';
        }
        if (!in_array($datos['taller'], $talleres, true)) $errores[] = 'Selecciona un taller válido.';         
        if (!in_array($datos['turno'], $turnos, true)) $errores[] = 'Selecciona un turno válido.';         
        $token = $_POST['csrf'] ?? null;
	if (!$errores) {     
            $consulta = $conexion->prepare(                 
                'INSERT INTO inscripciones (nombre, email, taller, turno)
                 VALUES (:nombre, :email, :taller, :turno)'
            );
            $consulta->execute($datos);   
            $_SESSION['guardado'] = true;             
            header('Location: paso08.php', true, 303);             
            exit;
        }
    }
    $entrada = $_GET['nombre'] ?? '';     
    $busqueda = is_string($entrada) ? trim($entrada) : '';     
    $condiciones = [];     
    $parametros = [];     
    if ($busqueda !== '') {       
        $condiciones[] = 'LOCATE(:nombre, nombre) > 0';         
        $parametros['nombre'] = $busqueda;
    }     
    $taller = in_array($_GET['taller'] ?? '', $talleres, true) ? $_GET['taller'] : '';     
    $turno = in_array($_GET['turno'] ?? '', $turnos, true) ? $_GET['turno'] : '';     
    if ($taller !== '') {
        $condiciones[] = 'taller = :taller';         
        $parametros['taller'] = $taller;
    }
    if ($turno !== '') {
        $condiciones[] = 'turno = :turno';         
        $parametros['turno'] = $turno;
    }
    $sql = 'SELECT id, nombre, taller, turno, fecha FROM inscripciones';     
    if ($condiciones) $sql .= ' WHERE ' . implode(' AND ', $condiciones);     
    $sql .= ' ORDER BY fecha DESC, id DESC LIMIT 100';     
    $consulta = $conexion->prepare($sql);     
    $consulta->execute($parametros);     
    $filas = $consulta->fetchAll();     
    // El paso 06 solo consultaba el listado filtrado. Esta segunda consulta cuenta toda la tabla.
    // GROUP BY agrupa por taller y COUNT(*) cuenta las inscripciones de cada grupo.
    $totales = $conexion->query(
        'SELECT taller, COUNT(*) AS total FROM inscripciones GROUP BY taller'
    // FETCH_KEY_PAIR usa el nombre del taller como clave y el total como valor.
    )->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $e) {     
    error_log($e->getMessage());     
    http_response_code(500);     
    $errores[] = 'No se ha podido acceder a la base de datos.';
}
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Paso 7: Contar inscripciones por taller</title><link rel="stylesheet" href="style.css"></head><body>
<header><span>PRÁCTICA · PHP + MARIADB · PASO 07</span><h1>Contar inscripciones por taller</h1><p>Añadir una consulta de agrupación al listado.</p></header><main>
<nav aria-label="Pasos"><a href="paso01.php">01</a> · <a href="paso02.php">02</a> · <a href="paso03.php">03</a> · <a href="paso04.php">04</a> · <a href="paso05.php">05</a> · <a href="paso06.php">06</a> · <a href="paso07.php">07</a> · <a href="paso08.php">08</a> · <a href="index.html">Guía de pasos</a></nav>
<section class="panel" style="margin:20px 0"><h2>Solución de este paso</h2><ol><li>Conserva la funcionalidad del paso 6.</li><li>Escribe una consulta con COUNT(*) y GROUP BY taller.</li><li>Construye un mapa taller → total a partir de los resultados.</li><li>Muestra los tres talleres en las tarjetas; si un taller no tiene registros, muestra 0.</li><li>Las tarjetas cuentan toda la tabla, independientemente de los filtros del listado.</li><li>Comprueba que los tres contadores coinciden con los registros que has insertado.</li></ol><p>Esta página contiene la solución de este paso. Las funciones de pasos posteriores aún no están activas.</p></section>
<aside class="aviso">Práctica pública: utiliza datos ficticios.</aside>
<!-- Las tarjetas del paso 06 mostraban guiones. Ahora cada tarjeta muestra su total y usa 0 si no hay inscripciones. -->
<section class="stats"><article><strong><?=   h($totales['Fotografía'] ?? 0) ?></strong><span>Fotografía</span></article><article><strong><?= h($totales['Robótica'] ?? 0) ?></strong><span>Robótica</span></article><article><strong><?= h($totales['Programación'] ?? 0) ?></strong><span>Programación</span></article></section>
<div class="layout"><section class="panel"><span class="paso">GUARDAR DATOS</span><h2>Reserva tu plaza</h2>
<div id="mensajes" aria-live="polite"><?php   if ($mensaje !== ''): ?><div class="ok" role="status"><?=   h($mensaje) ?></div><?php endif; ?>
<?php   if ($errores): ?><div class="error" role="alert"><ul>
<?php   foreach ($errores as $error): ?><li><?= h($error) ?></li><?php endforeach; ?>
</ul></div><?php endif; ?></div>
<!-- Los formularios de inscripción y búsqueda envían sus peticiones al paso 07. -->
<form method="post" action="paso08.php">
<label for="nombre">Nombre y apellidos</label>
<input id="nombre" name="nombre" value="<?=   h($datos['nombre']) ?>" maxlength="100" required placeholder="Alex Ejemplo">
<label for="email">Correo electrónico</label>
<input id="email" name="email" value="<?= h($datos['email']) ?>" type="email" maxlength="190" required placeholder="alex@example.com">
<label for="taller">Taller</label><select id="taller" name="taller" required><option value="">Selecciona un taller</option><option value="Fotografía" <?=   $datos['taller'] === 'Fotografía' ? 'selected' : '' ?>>Fotografía</option><option value="Robótica" <?= $datos['taller'] === 'Robótica' ? 'selected' : '' ?>>Robótica</option><option value="Programación" <?= $datos['taller'] === 'Programación' ? 'selected' : '' ?>>Programación</option></select>
<label for="turno">Turno</label><select id="turno" name="turno" required><option value="">Selecciona un turno</option><option value="Mañana" <?=   $datos['turno'] === 'Mañana' ? 'selected' : '' ?>>Mañana</option><option value="Tarde" <?= $datos['turno'] === 'Tarde' ? 'selected' : '' ?>>Tarde</option></select>
<button type="submit">Guardar inscripción →</button></form></section><section class="panel"><span class="paso">CONSULTAR DATOS</span><h2>Inscripciones</h2>
<form method="get" action="paso08.php" class="filtros"><div><label for="buscar">Buscar por nombre</label><input id="buscar" name="nombre" value="<?=   h($busqueda) ?>" placeholder="Nombre del participante"></div>
<div><label for="f-taller">Taller</label><select id="f-taller" name="taller"><option value="">Todos</option><option value="Fotografía" <?=   $taller === 'Fotografía' ? 'selected' : '' ?>>Fotografía</option><option value="Robótica" <?= $taller === 'Robótica' ? 'selected' : '' ?>>Robótica</option><option value="Programación" <?= $taller === 'Programación' ? 'selected' : '' ?>>Programación</option></select></div>
<div><label for="f-turno">Turno</label><select id="f-turno" name="turno"><option value="">Todos</option><option value="Mañana" <?=   $turno === 'Mañana' ? 'selected' : '' ?>>Mañana</option><option value="Tarde" <?= $turno === 'Tarde' ? 'selected' : '' ?>>Tarde</option></select></div>
<button type="submit">Filtrar</button><a href="paso08.php">Limpiar filtros</a></form>
<div class="tabla"><table><thead><tr><th>Participante</th><th>Taller</th><th>Turno</th><th>Fecha</th></tr></thead><tbody>
<?php   foreach ($filas as $fila): ?>
<tr><td><?= h($fila['nombre']) ?></td><td><?= h($fila['taller']) ?></td><td><?= h($fila['turno']) ?></td><td><?= h($fila['fecha']) ?></td></tr>
<?php endforeach; ?>
<?php   if (!$filas): ?><tr><td colspan="4" class="vacio">No hay inscripciones que mostrar.</td></tr><?php endif; ?>
</tbody></table></div></section></div>
<footer>Formulario → PHP → MariaDB → consulta → HTML</footer></main></body></html>
