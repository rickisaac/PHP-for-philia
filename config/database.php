<?php
$envFile = __DIR__ . '/../.env';
$env = [];
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        $env[trim($name)] = trim($value);
    }
}

function getEnvVar($key, $default = '') {
    global $env;
    return $env[$key] ?? $default;
}

$host = getEnvVar('DB_HOST', '127.0.0.1');
$db   = getEnvVar('DB_DATABASE', 'philia_events');
$user = getEnvVar('DB_USERNAME', 'root');
$pass = getEnvVar('DB_PASSWORD', '');
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // throw new \PDOException($e->getMessage(), (int)$e->getCode());
    // For setup purposes when DB is not available, fail gracefully
    $pdo = null;
}
return $pdo;
