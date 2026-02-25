<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

include "konekdb.php";

// Ambil data (tambahkan pengecekan biar gak error kalau kosong)
$nama    = $_POST['nama'] ?? '';
$nis     = $_POST['nis'] ?? '';
$tplahir = $_POST['tplahir'] ?? '';
$tglahir = $_POST['tglahir'] ?? '';
$kelamin = $_POST['kelamin'] ?? '';
$agama   = $_POST['agama'] ?? '';
$alamat  = $_POST['alamat'] ?? '';

try {
    // Cek dulu apakah data kosong?
    if(empty($nis) || empty($nama)) {
        throw new Exception("NIS dan Nama tidak boleh kosong!");
    }

    $sql = "INSERT INTO siswa (nis, nama, tplahir, tglahir, kelamin, agama, alamat) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    
    // Eksekusi
    $result = $stmt->execute([$nis, $nama, $tplahir, $tglahir, $kelamin, $agama, $alamat]);

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Data berhasil disimpan']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan, tapi tidak ada exception']);
    }

} catch (PDOException $e) {
    // INI YANG PENTING: Menangkap error database (misal: Duplicate Entry)
    echo json_encode([
        'success' => false, 
        'message' => 'Database Error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    // Menangkap error umum
    echo json_encode([
        'success' => false, 
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>