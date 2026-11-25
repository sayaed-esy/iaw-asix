<?php
/*
PLANTILLA PARA COMPLETAR. No contiene la solución PHP ni SQL.
Copia a este archivo lo que hayas resuelto en el paso anterior.
Escribe aquí el procesamiento que deba ocurrir antes de generar HTML:
conexión, sesión, validación, consultas y redirecciones.
Los bloques PHP posteriores sirven para insertar resultados en la página.
*/
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Paso 4: Consultar y mostrar inscripciones</title><link rel="stylesheet" href="style.css"></head><body>
<header><span>PRÁCTICA · PHP + MARIADB · PASO 04</span><h1>Consultar y mostrar inscripciones</h1><p>Recuperar filas y construir una tabla HTML.</p></header><main>
<nav aria-label="Pasos"><a href="paso01.php">01</a> · <a href="paso02.php">02</a> · <a href="paso03.php">03</a> · <a href="paso04.php">04</a> · <a href="paso05.php">05</a> · <a href="paso06.php">06</a> · <a href="paso07.php">07</a> · <a href="paso08.php">08</a> · <a href="index.html">Guía de pasos</a></nav>
<section class="panel" style="margin:20px 0"><h2>Tu trabajo en este paso</h2><ol><li>Conserva la funcionalidad de registro del paso 3.</li><li>Escribe un SELECT de id, nombre, taller, turno y fecha, ordenado por fecha descendente e id descendente.</li><li>Limita el listado a los 100 registros más recientes.</li><li>Recorre los resultados y genera una fila HTML por inscripción.</li><li>Escapa los datos que insertes en HTML con htmlspecialchars y UTF-8.</li><li>Muestra un aviso si no hay resultados. No publiques el correo en el listado.</li></ol><p>Esta página es una plantilla: los botones y las tarjetas solo tendrán funcionalidad cuando escribas el PHP correspondiente.</p></section>
<aside class="aviso">Práctica pública: utiliza datos ficticios.</aside>
<section class="stats"><article><strong><!-- TODO: total Fotografía -->—</strong><span>Fotografía</span></article><article><strong><!-- TODO: total Robótica -->—</strong><span>Robótica</span></article><article><strong><!-- TODO: total Programación -->—</strong><span>Programación</span></article></section>
<div class="layout"><section class="panel"><span class="paso">GUARDAR DATOS</span><h2>Reserva tu plaza</h2>
<div id="mensajes" aria-live="polite"><?php /* TODO: mensajes de conexión, errores o confirmación; escapa su contenido. */ ?></div>
<form method="post" action="paso04.php">
<!-- PASO 8: añade aquí un input hidden con el token CSRF generado por PHP. -->
<label for="nombre">Nombre y apellidos</label>
<input id="nombre" name="nombre" maxlength="100" required placeholder="Alex Ejemplo">
<label for="email">Correo electrónico</label>
<input id="email" name="email" type="email" maxlength="190" required placeholder="alex@example.com">
<label for="taller">Taller</label><select id="taller" name="taller" required><option value="">Selecciona un taller</option><option>Fotografía</option><option>Robótica</option><option>Programación</option></select>
<label for="turno">Turno</label><select id="turno" name="turno" required><option value="">Selecciona un turno</option><option>Mañana</option><option>Tarde</option></select>
<button type="submit">Guardar inscripción →</button></form></section><section class="panel"><span class="paso">CONSULTAR DATOS</span><h2>Inscripciones</h2>
<form method="get" action="paso04.php" class="filtros"><div><label for="buscar">Buscar por nombre</label><input id="buscar" name="nombre" placeholder="Nombre del participante"></div>
<div><label for="f-taller">Taller</label><select id="f-taller" name="taller"><option value="">Todos</option><option>Fotografía</option><option>Robótica</option><option>Programación</option></select></div>
<div><label for="f-turno">Turno</label><select id="f-turno" name="turno"><option value="">Todos</option><option>Mañana</option><option>Tarde</option></select></div>
<button type="submit">Filtrar</button><a href="paso04.php">Limpiar filtros</a></form>
<div class="tabla"><table><thead><tr><th>Participante</th><th>Taller</th><th>Turno</th><th>Fecha</th></tr></thead><tbody>
<?php /* TODO: sustituye la fila de plantilla por el bucle y el mensaje de lista vacía. */ ?>
<tr><td colspan="4" class="vacio">Zona reservada a los resultados de tu consulta.</td></tr>
</tbody></table></div></section></div>
<footer>Formulario → PHP → MariaDB → consulta → HTML</footer></main></body></html>
