<?php
include '../db/db.php';

$sql = "SELECT L.*, P.Nama, P.Email
        FROM Laporan L 
        JOIN Pengguna P ON L.User_ID = P.User_ID
        ORDER BY L.Tanggal_kejadian DESC"; //query utk menampilkan
        
$result = $conn->query($sql); //menjalankan query sama siapin array kosong buat nyimpan hasil
$data = [];

while ($row = $result->fetch_assoc()) { //masukin data ke array
    $data[] = $row;
}

echo json_encode($data);
?>
