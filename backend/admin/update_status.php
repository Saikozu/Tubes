<?php
include '../db/db.php';

$laporan_id = $_POST['laporan_id']; //mengambil data dari post
$status = $_POST['status'];

$sql = "UPDATE Laporan SET Status_laporan = ? WHERE Laporan_ID = ?"; // quer sql untuk update data
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $status, $laporan_id); // mengikat parameter ke statement (string sm integer)

if ($stmt->execute()) { //menjalan query
    echo json_encode(["message" => "Status laporan berhasil diperbarui"]);
} else {
    echo json_encode(["error" => $stmt->error]);
}
?>