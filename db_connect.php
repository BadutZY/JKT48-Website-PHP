<?php
$host = 'localhost';  // Biasanya localhost untuk XAMPP/WAMP
$db = 'jkt48_db';
$user = 'root';  // Username phpMyAdmin
$pass = '';  // Password phpMyAdmin (kosong jika default)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>