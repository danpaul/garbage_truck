<?php

declare(strict_types=1);

echo "PHP + Nginx + Postgres + pgAdmin stack is running.\n\n";

$host = getenv('DB_HOST') ?: 'postgres';
$dbname = getenv('DB_NAME') ?: 'app_db';
$user = getenv('DB_USER') ?: 'app_user';
$pass = getenv('DB_PASSWORD') ?: 'app_password';
$port = getenv('DB_PORT') ?: '5432';

$dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', $host, $port, $dbname);

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $pdo->query('SELECT 1');
    $version = $pdo->query('SELECT version()')->fetchColumn();
    echo "Database (PDO): OK\n";
    echo is_string($version) ? $version . "\n" : '';
} catch (PDOException $e) {
    echo "Database (PDO): FAILED — " . $e->getMessage() . "\n";
}
