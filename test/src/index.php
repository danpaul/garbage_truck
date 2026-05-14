<?php

declare(strict_types=1);

require __DIR__ . '/GarbageTruck.php';

echo "PHP + Nginx + Postgres + pgAdmin stack is running.\n\n";

$host = getenv('DB_HOST') ?: 'postgres';
$dbname = getenv('DB_NAME') ?: 'app_db';
$user = getenv('DB_USER') ?: 'app_user';
$pass = getenv('DB_PASSWORD') ?: 'app_password';
$port = getenv('DB_PORT') ?: '5432';

$truck = new GarbageTruck($host, $dbname, $user, $pass, $port);
// $truck->init();

echo "done";
