<?php
include '../db/db.php';

$sql = "SELECT M.*, P.Nama, P.Email 
        FROM Masukan M 
        JOIN Pengguna P ON M.User_ID = P.User_ID
        ORDER BY M.Tanggal DESC"; //query sql 

$result = $conn->query($sql); //menjalankan query sama siapin array kosong buat nyimpan hasil
$data = [];

while ($row = $result->fetch_assoc()) { //masukin data ke array
    $data[] = $row;
}

echo json_encode($data);
?>
