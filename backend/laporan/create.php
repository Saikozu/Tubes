<?php
session_start(); //mengambil data dari session

include '../db/db.php';

$user_id = $_SESSION['User_ID'] ?? 0; //mengambil user_id dari session
if ($user_id <= 0 ) {
    echo json_encode(["message" => "Login terlebih dahulu"]);
    exit;
}
$jenis_masalah = $_POST['jenis_masalah']; //mengambil data dari form
$deskripsi = $_POST['deskripsi'];
$jalan = $_POST['jalan'];
$kota = $_POST['kota'];
$tanggal = $_POST['tanggal'];
$waktu = $_POST['waktu'];
$status = "Menunggu";

$sql = "INSERT INTO Laporan (User_ID, Jenis_masalah, Deskripsi, Jalan, Kota, Tanggal_kejadian, Waktu_kejadian, Status_laporan) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?)"; // query insert untuk menyimpan laporan ke db

$stmt = $conn->prepare($sql); 
$stmt->bind_param("isssssss", $user_id, $jenis_masalah, $deskripsi, $jalan, $kota, $tanggal, $waktu, $status); //menghubungkan data dengan query atau mengikat parameter ke statement (i = integer, s = string)

if ($stmt->execute()) { //mengirimkan query ke db atau // Menjalankan statement dan memeriksa apakah berhasil
    echo json_encode(["message" => "Laporan berhasil dikirim"]);
} else {
    echo json_encode(["error" => $stmt->error]);
}
?>