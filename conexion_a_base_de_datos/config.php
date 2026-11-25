<?php
/* Completa este archivo con constantes o variables para:
   host, base de datos, usuario y contraseña.
   No imprimas estos valores.
   En el paso 8, mueve el archivo fuera del Document Root
   y actualiza la ruta desde la que lo cargas. */

const DB_USER = 'talleres_app';
define('DB_PASSWORD', getenv('TALLERES_DB_PASSWORD') ?: '');

date_default_timezone_set('Europe/Madrid');

