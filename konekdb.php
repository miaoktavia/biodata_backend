<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

$db_name = "sekolahh";
$db_server = "localhost";
$db_user = "root";
$db_pass = "";
$db_port = "8111"; // Sesuaikan dengan port di XAMPP kamu

try {
    // Menambahkan parameter port pada DSN PDO
    $db = new PDO("mysql:host={$db_server};port={$db_port};dbname={$db_name};charset=utf8", $db_user, $db_pass);
    
    $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode([
        "success" => false, 
        "message" => "Koneksi Gagal: " . $e->getMessage()
    ]);
    exit; 
}
?>