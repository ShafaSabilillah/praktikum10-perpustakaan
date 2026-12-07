<?php
require_once "auth.php";
require_once "koneksi.php";

// Memastikan data dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: data_anggota.php");
    exit;
}

// Mengambil ID anggota
$id = $_POST['id'];

// 1. Ambil dan periksa id
$id = isset($_POST["id"]) ? trim($_POST["id"]) : "";

if ($id === "" || !ctype_digit($id)) {
    header("Location: data_anggota.php?status=id_tidak_valid");
    exit;
}
$id_angka = (int) $id;

// Membuat query DELETE
$query = "DELETE FROM anggota WHERE id = ?";
// Menyiapkan prepared statement
$stmt = mysqli_prepare($koneksi, $query);
// Mengikat parameter
mysqli_stmt_bind_param($stmt, "i", $id);

// Menjalankan query DELETE
if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data_anggota.php");
    exit;
} else {
    die("Gagal meghapus data: " . mysqli_stmt_error($stmt));
}

?>