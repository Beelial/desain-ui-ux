<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama_barang = "Xiaomi Redmi Note 10 5G";
  $deskripsi = "Year : 2021 | Model : Xiaomi Redmi Note 10 | Warna Abu";
  $total = "Rp. 2.599.000,-";
  $tipe_pembayaran = $_POST['tipe_pembayaran'];
  $atas_nama = $_POST['atas_nama'];
  $nomor_akun = $_POST['nomor_akun'];
  $no_hp = $_POST['kirim_nomor'];
  $email = $_POST['kirim_email'];
} else {
  header("Location: index.html");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Konfirmasi Pembayaran</title>
</head>
<body style="font-family: Arial; margin: 40px; background-color: white;">

  <div style="max-width: 700px; margin: auto; background: white; padding: 20px; border-radius: 10px; border: 1px solid #ccc;">
    <h3 style="text-align:center;">Konfirmasi Pembayaran</h3>
    <hr>

    <p><b>Nama Barang :</b> <?= htmlspecialchars($nama_barang) ?></p>
    <p><b>Deskripsi :</b> <?= htmlspecialchars($deskripsi) ?></p>
    <p><b>Total Amount :</b> <?= htmlspecialchars($total) ?></p>
    <hr>

    <p><b>Tipe Pembayaran :</b> <?= htmlspecialchars($tipe_pembayaran) ?></p>
    <p><b>Atas Nama :</b> <?= htmlspecialchars($atas_nama) ?></p>
    <p><b>Nomor Akun :</b> <?= htmlspecialchars($nomor_akun) ?></p>
    <p><b>Kirim ke Nomor :</b> <?= htmlspecialchars($no_hp) ?></p>
    <p><b>Kirim ke Email :</b> <?= htmlspecialchars($email) ?></p>

    <hr>
    <p style="margin-top:20px; color:green;"><b>Status:</b> Pembayaran sedang diproses...</p>

    <a href="index.html" style="display:inline-block; margin-top:20px; padding:8px 15px; background-color:#007bff; color:white; text-decoration:none; border-radius:5px;">Konfirmasi</a>
  </div>

</body>
</html>
