<?php


$host = "localhost";
$db   = "produto";
$user = "postgres";
$pass = "09021997ale";
$port = "5432"; 

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$db;";
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

   // echo "✅ Conectado ao PostgreSQL com sucesso!";
} catch (PDOException $e) {
   echo "❌ Erro: " . $e->getMessage();
}



?>