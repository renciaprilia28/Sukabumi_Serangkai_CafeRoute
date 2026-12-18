<?php
$host = 'localhost';
$db   = 'sukabumi_serangkai_cafferoute';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
try { $pdo = new PDO($dsn, $user, $pass, $options); }
catch (PDOException $e) { http_response_code(500); die("Database belum terhubung. Periksa config/database.php dan import database.sql. Detail: " . htmlspecialchars($e->getMessage())); }
