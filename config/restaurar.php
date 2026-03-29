<?php
require_once __DIR__ . '/app_config.php';

// Ruta al archivo SQL que deseas restaurar
$backupFile = BACKUP_DIR . DIRECTORY_SEPARATOR . 'respaldo.sql';

if (!file_exists($backupFile)) {
    die('No se encontró el archivo de respaldo en: ' . $backupFile);
}

$passwordArg = DB_PASS !== '' ? ' --password="' . addcslashes(DB_PASS, "\\\"") . '"' : '';
$command = MYSQL_BIN
    . ' -h ' . escapeshellarg(DB_HOST)
    . ' -u ' . escapeshellarg(DB_USER)
    . $passwordArg
    . ' ' . escapeshellarg(DB_NAME)
    . ' < ' . escapeshellarg($backupFile)
    . ' 2>&1';

exec($command, $output, $result);

if ($result === 0) {
    echo 'La base de datos ha sido restaurada exitosamente.';
} else {
    echo 'Error al restaurar la base de datos. Verifica que `mysql` esté en PATH.';
}
?>
