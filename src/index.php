<?php

$host = 'mariadb';
$db = 'app';
$user = 'app';
$pass = 'app';
$charset = 'utf8mb4';
$port = 3306;

$dsn = "mysql:host={$host};port={$port};dbname={$db};charset={$charset}";

try {
  $pdo = new PDO(
    $dsn,
    $user,
    $pass,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
  );

  echo "PHP is running and connected to MariaDB successfully!";
} catch (PDOException $e) {
  echo "Database connection failed: {$e->getMessage()}";
}
