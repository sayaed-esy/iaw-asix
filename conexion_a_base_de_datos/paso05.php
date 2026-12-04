<?php
session_start();
require __DIR__ . '/config.php';
function h($valor) { return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8'); }
$datos = ['nombre' => '', 'email' => '', 'taller' => '', 'turno' => ''];
$talleres = ['Fotografía', 'Robótica', 'Programación'];
$turnos = ['Mañana', 'Tarde'];
$errores = [];
$mensaje = '';
$filas = [];
$busqueda = '';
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
        if (!$errores) {
            $consulta = $conexion->prepare(
                'INSERT INTO inscripciones (nombre, email, taller, turno)
                 VALUES (:nombre, :email, :taller, :turno)'
            );
            $consulta->execute($datos);
            $_SESSION['guardado'] = true;
            header('Location: paso05.php', true, 303);
            exit;
        }
    }
    $entrada = $_GET['nombre'] ?? '';
    $busqueda = is_string($entrada) ? trim($entrada) : '';
    $sql = 'SELECT id, nombre, taller, turno, fecha FROM inscripciones';
    $parametros = [];
    if ($busqueda !== '') {
        $sql .= ' WHERE LOCATE(:nombre, nombre) > 0';
        $parametros['nombre'] = $busqueda;
    }
    $sql .= ' ORDER BY fecha DESC, id DESC LIMIT 100';
    $consulta = $conexion->prepare($sql);
    $consulta->execute($parametros);
    $filas = $consulta->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    $errores[] = 'No se ha podido acceder a la base de datos.';
}
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Paso 5: Buscar por nombre</title><link rel="stylesheet" href="style.css"></head><body>
<header><span>PRÁCTICA · PHP + MARIADB · PASO 05</span><h1>Buscar por nombre</h1><p>Consultar utilizando un parámetro recibido por GET.</p></header><main>
<nav aria-label="Pasos"><a href="paso01.php">01</a> · <a href="paso02.php">02</a> · <a href="paso03.php">03</a> · <a href="paso04.php">04</a> · <a href="paso05.php">05</a> · <a href="paso06.php">06</a> · <a href="paso07.php">07</a> · <a href="paso08.php">08</a> · <a href="index.html">Guía de pasos</a></nav>
<section class="panel" style="margin:20px 0"><h2>Solución de este paso</h2><ol><li>Conserva el registro y el listado del paso 4.</li><li>Recoge el campo nombre del formulario GET. Diferencia este dato del nombre recibido por POST.</li><li>Si la búsqueda está vacía, muestra el listado general.</li><li>Si hay búsqueda, prepara un SELECT que encuentre coincidencias parciales en nombre.</li><li>Pasa el criterio como parámetro; no lo concatenes directamente en el SQL.</li><li>Conserva la búsqueda en el campo y verifica que un nombre con apóstrofo no rompe la consulta.</li></ol><p>Esta página contiene la solución de este paso. Las funciones de pasos posteriores aún no están activas.</p></section>
<aside class="aviso">Práctica pública: utiliza datos ficticios.</aside>
<section class="stats"><article><strong>—</strong><span>Fotografía</span></article><article><strong>—</strong><span>Robótica</span></article><article><strong>—</strong><span>Programación</span></article></section>
<div class="layout"><section class="panel"><span class="paso">GUARDAR DATOS</span><h2>Reserva tu plaza</h2>
<div id="mensajes" aria-live="polite"><?php   if ($mensaje !== ''): ?><div class="ok" role="status"><?=   h($mensaje) ?></div><?php endif; ?>
<?php   if ($errores): ?><div class="error" role="alert"><ul>
<?php   foreach ($errores as $error): ?><li><?= h($error) ?></li><?php endforeach; ?>
</ul></div><?php endif; ?></div>
<form method="post" action="paso05.php">
<label for="nombre">Nombre y apellidos</label>
<input id="nombre" name="nombre" value="<?=   h($datos['nombre']) ?>" maxlength="100" required placeholder="Alex Ejemplo">
<label for="email">Correo electrónico</label>
<input id="email" name="email" value="<?= h($datos['email']) ?>" type="email" maxlength="190" required placeholder="alex@example.com">
<label for="taller">Taller</label><select id="taller" name="taller" required><option value="">Selecciona un taller</option><option value="Fotografía" <?=   $datos['taller'] === 'Fotografía' ? 'selected' : '' ?>>Fotografía</option><option value="Robótica" <?= $datos['taller'] === 'Robótica' ? 'selected' : '' ?>>Robótica</option><option value="Programación" <?= $datos['taller'] === 'Programación' ? 'selected' : '' ?>>Programación</option></select>
<label for="turno">Turno</label><select id="turno" name="turno" required><option value="">Selecciona un turno</option><option value="Mañana" <?=   $datos['turno'] === 'Mañana' ? 'selected' : '' ?>>Mañana</option><option value="Tarde" <?= $datos['turno'] === 'Tarde' ? 'selected' : '' ?>>Tarde</option></select>
<button type="submit">Guardar inscripción →</button></form></section><section class="panel"><span class="paso">CONSULTAR DATOS</span><h2>Inscripciones</h2>
<form method="get" action="paso05.php" class="filtros"><div><label for="buscar">Buscar por nombre</label><input id="buscar" name="nombre" value="<?=   h($busqueda) ?>" placeholder="Nombre del participante"></div>
<button type="submit">Filtrar</button><a href="paso05.php">Limpiar filtros</a></form>
<div class="tabla"><table><thead><tr><th>Participante</th><th>Taller</th><th>Turno</th><th>Fecha</th></tr></thead><tbody>
<?php   foreach ($filas as $fila): ?>
<tr><td><?= h($fila['nombre']) ?></td><td><?= h($fila['taller']) ?></td><td><?= h($fila['turno']) ?></td><td><?= h($fila['fecha']) ?></td></tr>
<?php endforeach; ?>
<?php   if (!$filas): ?><tr><td colspan="4" class="vacio">No hay inscripciones que mostrar.</td></tr><?php endif; ?>
</tbody></table></div></section></div>
<footer>Formulario → PHP → MariaDB → consulta → HTML</footer></main></body></html>
