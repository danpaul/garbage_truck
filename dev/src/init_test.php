<?php

declare(strict_types=1);

/**
 * Creates database "test" and table "test" if they do not exist.
 * Run: docker compose exec php php /var/www/html/init_test.php
 */

$host = getenv('DB_HOST') ?: 'postgres';
$adminDb = getenv('DB_ADMIN_DATABASE') ?: 'postgres';
$user = getenv('DB_USER') ?: 'app_user';
$pass = getenv('DB_PASSWORD') ?: 'app_password';
$port = getenv('DB_PORT') ?: '5432';

$targetDb = 'test';
$tableName = 'test';

$adminDsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', $host, $port, $adminDb);

try {
    $pdo = new PDO($adminDsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $checkDb = $pdo->prepare('SELECT 1 FROM pg_database WHERE datname = :name');
    $checkDb->execute(['name' => $targetDb]);
    if ($checkDb->fetchColumn() === false) {
        $pdo->exec('CREATE DATABASE ' . $targetDb);
        echo "Database \"{$targetDb}\": created.\n";
    } else {
        echo "Database \"{$targetDb}\": already exists.\n";
    }

    $pdo = null;

    $targetDsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', $host, $port, $targetDb);
    $pdo = new PDO($targetDsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $pdo->exec(sprintf(
        'CREATE TABLE IF NOT EXISTS %s (id SERIAL PRIMARY KEY)',
        $tableName
    ));
    echo "Table \"{$tableName}\": ensured.\n";
} catch (PDOException $e) {
    fwrite(STDERR, 'Error: ' . $e->getMessage() . "\n");
    exit(1);
}
