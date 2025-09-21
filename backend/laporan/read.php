<?php
include '../db/db.php';

$user_id = $_GET['user_id']; //mengambil user id dari parameter get

$sql = "SELECT L.*, P.Nama, P.Email 
        FROM Laporan L 
        JOIN Pengguna P ON L.User_ID = P.User_ID 
        WHERE L.User_ID = ? 
        ORDER BY L.Tanggal_kejadian DESC"; //query sql untuk menampilkan laporan join dengan pengguna
$stmt = $conn->prepare($sql); 
$stmt->bind_param("i", $user_id); //menghubungkan data dengan query atau mengikat parameter ke statement (i = integer)
$stmt->execute(); //menjalankan statemennt

$result = $stmt->get_result(); //mengambil hasil query
$data = []; //menyimpan data dgn array kosong

while ($row = $result->fetch_assoc()) { //mengambil data dari hasil query
    $data[] = $row; //menambahkan data ke array
}

echo json_encode($data); //mengubah data array menjadi json dan menampilkan
?>