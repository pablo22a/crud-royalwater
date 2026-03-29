<?php
set_time_limit(300); // 5 minutos

require_once __DIR__ . '/app_config.php';

// Configuración de la zona horaria
date_default_timezone_set('America/Hermosillo'); // Establecer zona horaria a Hermosillo, Sonora

// Configuración de la base de datos
$dbHost = DB_HOST;
$dbUser = DB_USER;
$dbPass = DB_PASS;
$dbName = DB_NAME;

// Archivo de respaldo
if (!is_dir(BACKUP_DIR)) {
    mkdir(BACKUP_DIR, 0777, true);
}

$backupFile = BACKUP_DIR . DIRECTORY_SEPARATOR . 'respaldo_' . date('Y-m-d_H-i-s') . '.sql';

// Comando para realizar el respaldo
$passwordArg = $dbPass !== '' ? ' --password="' . addcslashes($dbPass, "\\\"") . '"' : '';
$command = MYSQLDUMP_BIN
    . ' -h ' . escapeshellarg($dbHost)
    . ' -u ' . escapeshellarg($dbUser)
    . $passwordArg
    . ' ' . escapeshellarg($dbName)
    . ' > ' . escapeshellarg($backupFile)
    . ' 2>&1';

// Ejecutar el comando
exec($command, $output, $result);

// Verificar el resultado de la ejecución
if ($result === 0) {
    echo "Respaldo creado exitosamente en: " . basename($backupFile);
} else {
    echo "Error al crear el respaldo. Verifica que `mysqldump` esté en PATH.";
}
?>
