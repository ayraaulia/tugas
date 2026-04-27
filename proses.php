<?php
include "koneksi.php";

$nama = $_POST["nama"];
$menu = $_POST["menu"];
$jumlah = $_POST["jumlah"];

if (empty($nama) || empty($menu) || empty($jumlah)) {
  $pesan = "Data tidak boleh kosong!";
} else {
  $query = "INSERT INTO orders (nama, menu, jumlah)
            VALUES ('$nama', '$menu', '$jumlah')";

  if (mysqli_query($conn, $query)) {
    $pesan = "Pesanan berhasil!";
  } else {
    $pesan = "Gagal menyimpan!";
  }
}
?>

<h2>Hasil Pesanan</h2>
<p>Nama: <?= $nama ?></p>
<p>Menu: <?= $menu ?></p>
<p>Jumlah: <?= $jumlah ?></p>
<p><?= $pesan ?></p>

<a href="index.php">Kembali</a>