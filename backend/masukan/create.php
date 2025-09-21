<?php
include '../db/db.php';

$user_id = $_POST['user_id'];
$deskripsi = $_POST['deskripsi'];

$sql = "INSERT INTO Masukan (User_ID, Deskripsi) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $user_id, $deskripsi);

if ($stmt->execute()) {
    echo json_encode(["message" => "Masukan berhasil dikirim"]);
} else {
    echo json_encode(["error" => $stmt->error]);
}


?>
