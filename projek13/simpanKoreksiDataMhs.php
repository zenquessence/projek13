<?php
include 'koneksi.php';

// Fungsi untuk membersihkan input
function bersih($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Ambil dan bersihkan data
$id = $_POST['id'];
$xnim = bersih($_POST['nim']);
$xnama = bersih($_POST['nama']);
$xtempatLahir = bersih($_POST['tempatLahir']);
$xtanggalLahir = date('Y-m-d', strtotime(bersih($_POST['tanggalLahir']))); // Format ke Y-m-d
$xjmlSaudara = (int)bersih($_POST['jumlahSaudara']);
$xalamat = bersih($_POST['alamat']);
$xkota = bersih($_POST['kota']);
$xjk = ($_POST['jk'] == 'Pria') ? 'L' : 'P';  // Konversi Pria->L, Wanita->P
$xstatusKeluarga = bersih($_POST['statusKeluarga']);
$xhobi = isset($_POST['hobi']) ? implode(', ', array_map('bersih', $_POST['hobi'])) : '';
$xemail = bersih($_POST['email']);

if (empty($id)) {
    die("ERROR: ID tidak ditemukan");
}

// Gunakan prepared statement untuk mencegah SQL Injection
$sql = "UPDATE mhs SET 
        nim = ?, 
        nama = ?, 
        tempatLahir = ?, 
        tanggalLahir = ?, 
        jmlSaudara = ?, 
        alamat = ?, 
        kota = ?, 
        jenisKelamin = ?, 
        statusKeluarga = ?, 
        hobi = ?, 
        email = ? 
        WHERE id = ?";

$stmt = $koneksi->prepare($sql);
$stmt->bind_param("ssssissssssi", 
    $xnim, 
    $xnama, 
    $xtempatLahir, 
    $xtanggalLahir, 
    $xjmlSaudara, 
    $xalamat, 
    $xkota, 
    $xjk, 
    $xstatusKeluarga, 
    $xhobi, 
    $xemail, 
    $id
);

$success = $stmt->execute();
$stmt->close();
$koneksi->close();

if ($success) {
    header('Location: tampilDataMhs.php');
    exit();
} else {
    die("Error: " . $koneksi->error);
}
?>