<?php
$host = 'localhost';
$user = 'root';
$password = 'root';
$dbname = 'maturita';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Chyba připojení k databázi: " . $e->getMessage());
}
?>