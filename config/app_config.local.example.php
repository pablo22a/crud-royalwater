<?php

// Copia este archivo a app_config.local.php y completa tus credenciales locales.

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'TU_PASSWORD_MYSQL');
define('DB_NAME', 'royalwaterdb');

define('MYSQLDUMP_BIN', 'mysqldump');
define('MYSQL_BIN', 'mysql');

define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls'); // tls | ssl
define('SMTP_AUTH', true);
define('SMTP_USER', 'tu_correo@gmail.com');
define('SMTP_PASS', 'tu_app_password');
define('SMTP_FROM_EMAIL', 'tu_correo@gmail.com');
define('SMTP_FROM_NAME', 'Royal Water');
define('SMTP_TO_EMAIL', ''); // opcional para reportes
