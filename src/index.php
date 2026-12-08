<?php
// Test DB connection
$host = 'db';
$db   = $_ENV['MYSQL_DATABASE'] ?? 'appdb';
$user = $_ENV['MYSQL_USER']     ?? 'appuser';
$pass = $_ENV['MYSQL_PASSWORD'] ?? 'apppassword';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $status = '✅ Database connected successfully';
} catch (PDOException $e) {
    $status = '❌ DB connection failed: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head><title>Stack Test</title></head>
<body>
  <h1>PHP + Apache + MariaDB</h1>
  <p><strong>PHP version:</strong> <?= phpversion() ?></p>
  <p><strong>DB status:</strong> <?= $status ?></p>
</body>
</html>
