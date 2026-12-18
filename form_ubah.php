<?php
include "koneksi.php";

if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
  header("Location: tampil.php");
  exit;
}

$id   = (int) $_GET["id"];
$stmt = mysqli_prepare($koneksi, "SELECT * FROM mahasiswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
  die("Data tidak ditemukan. <a href='tampil.php'>Kembali</a>");
}

$daftar = ["Informatika", "Sistem Informasi", "Teknik Komputer"];
?>
<!DOCTYPE html>
<!--
  NIM          : 252520058
  Nama Lengkap : Rafi Kurnia Adzan
  Kelas        : TI B
-->
<html>
<head>
  <title>Ubah Mahasiswa</title>
</head>
<body>
  <h2>Ubah Data Mahasiswa</h2>
  <form action="proses_ubah.php" method="post">
    <input type="hidden" name="id" value="<?php echo $data["id"]; ?>">

    <p>NIM : <input type="text" name="nim" maxlength="10" required
      value="<?php echo htmlspecialchars($data["nim"]); ?>"></p>

    <p>Nama : <input type="text" name="nama" maxlength="50" required
      value="<?php echo htmlspecialchars($data["nama"]); ?>"></p>

    <p>Jurusan :
      <select name="jurusan" required>
        <?php foreach ($daftar as $j) {
          $sel = ($j == $data["jurusan"]) ? "selected" : "";
          echo "<option $sel>$j</option>";
        } ?>
      </select>
    </p>

    <p>Angkatan : <input type="number" name="angkatan" min="2000" max="2099" required
      value="<?php echo $data["angkatan"]; ?>"></p>

    <p>Email : <input type="email" name="email" maxlength="50" required
      value="<?php echo htmlspecialchars($data["email"]); ?>"></p>

    <p>Tanggal Lahir : <input type="date" name="tanggal_lahir" required
      value="<?php echo htmlspecialchars($data["tanggal_lahir"]); ?>"></p>

    <button type="submit">Simpan Perubahan</button>
    <a href="tampil.php">Batal</a>
  </form>
</body>
</html>