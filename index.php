<!DOCTYPE html>
<html>
<head>
  <title>Food Order</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
  <h2>Pesan Makanan</h2>

  <form action="proses.php" method="POST">
    <input type="text" name="nama" id="inputNama" placeholder="Nama pembeli">

    <select name="menu" id="inputMenu">
      <option value="">-- Pilih Menu --</option>
      <option value="Nasi Goreng">Nasi Goreng</option>
      <option value="Mie Ayam">Mie Ayam</option>
      <option value="Bakso">Bakso</option>
    </select>

    <input type="number" name="jumlah" id="inputJumlah" placeholder="Jumlah">

    <br><br>
    <button type="submit" id="btnSimpan">Pesan</button>
  </form>

  <button id="btnTema">Ubah Tema</button>

</div>

<script src="script.js"></script>
</body>
</html>