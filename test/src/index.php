<?php

declare(strict_types=1);

require __DIR__ . '/../../src/GT.php';
require __DIR__ . '/entities/Car.php';

$host = getenv('DB_HOST') ?: 'postgres';
$dbname = getenv('DB_NAME') ?: 'app_db';
$user = getenv('DB_USER') ?: 'app_user';
$pass = getenv('DB_PASSWORD') ?: 'app_password';
$port = getenv('DB_PORT') ?: '5432';

$gt = new GT([
    'host' => $host,
    'dbname' => $dbname,
    'user' => $user,
    'password' => $pass,
    'port' => $port,
]);
$gt->init();
$gt->syncIndexes([new Car()], true );



// $car = new Car();
// $car->make = 'Toyota';
// $car->model = 'Camry';
// $car->getIndexes();
// echo "done";
