<?php
include "koneksi.php";

// Ambil data dan sanitasi
function bersih($data)
{
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Ambil data dari input form
$xnim = bersih($_POST['nim'] ?? '');
$xnama = bersih($_POST['nama'] ?? '');
$xtempatlahir = bersih($_POST['tempatlahir'] ?? '');
$xtanggallahir = bersih($_POST['tanggallahir'] ?? '');
$xtgllahir = date("Y-m-d", strtotime($xtanggallahir));
$xjmlSaudara = bersih($_POST['jmlSaudara'] ?? '');
$xalamat = bersih($_POST['alamat'] ?? '');
$xkota = bersih($_POST['kota'] ?? '');
$xjk = bersih($_POST['jk'] ?? ''); // L / P
$xstatusKeluarga = bersih($_POST['statusKeluarga'] ?? ''); // K / B
$xhobi = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "";
$xemail = bersih($_POST['email'] ?? '');
$xraw_password = bersih($_POST['password'] ?? '');

// Lakukan validasi pada password asli
if (empty($xraw_password) || strlen($xraw_password) < 8) {
    die("Password minimal 8 karakter.");
}

// Hashing password menggunakan password_hash()
$hashed_password = password_hash($xraw_password, PASSWORD_BCRYPT);


$sql1 = "INSERT INTO mhs (nim, nama, tempatlahir, tanggallahir, jmlSaudara, alamat, kota, jenisKelamin, statusKeluarga, hobi, email, pass) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($koneksi, $sql1);
mysqli_stmt_bind_param($stmt, "ssssisssssss", $xnim, $xnama, $xtempatlahir, $xtgllahir, $xjmlSaudara, $xalamat, $xkota, $xjk, $xstatusKeluarga, $xhobi, $xemail, $hashed_password);

if (mysqli_stmt_execute($stmt)) {
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <title>Simpan Data</title>
        <link rel='stylesheet' href='style_mhs.css'>
        <style>
            body { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100vh; text-align: center; }
            .message { margin-bottom: 20px; font-size: 1.2em; }
        </style>
    </head>
    <body>
        <div class='message'>Data berhasil disimpan!</div>
        <a href='tampilDataMhs.php' class='btn-action btn-edit' style='text-decoration:none;'>Lihat Data</a>
    </body>
    </html>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
?>