<?php

$con = new mysqli('db', 'root', 'root123', 'uts_microservices_revolino');

if ($con) {
    //echo "Koneksi berhasil!";
}
// $host = "db";
// $db   = "belajardb";
// $user = "userku";
// $pass = "passku";

// try {
//     $pdo = new PDO("mysql:host=$host;port=3306;dbname=$db;charset=utf8mb4", $user, $pass, [
//         PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
//     ]);

//     echo "Koneksi Berhasil<br>";

//     // contoh query menggunakan PDO
//     $stmt = $pdo->query("SELECT * FROM berita");
//     while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
//         echo $row['judul'] . "<br>";
//     }

// } catch (PDOException $e) {
//     echo "Koneksi Gagal: " . $e->getMessage();
// }
