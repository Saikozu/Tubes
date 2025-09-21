<?php
session_start();//menyimpan daata pengguna selama masi login

if (!isset($_SESSION['User_ID'])) { //cek apa masi login
    echo json_encode(["logged_in" => false]);
    exit;
}

echo json_encode([ //kalo udh login, kirim data user
    "logged_in" => true,
    "user" => [
        "User_ID" => $_SESSION['User_ID'],
        "Nama" => $_SESSION['nama'],
        "Email" => $_SESSION['email'] ?? '',
        "Role" => $_SESSION['role']
    ]
]);
