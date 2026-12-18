<?php
include "koneksi.php";

$cari = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";
if ($cari !== "") {
  $like = "%" . $cari . "%";
  $stmt = mysqli_prepare($koneksi, "SELECT * FROM mahasiswa WHERE nama LIKE ? ORDER BY id DESC");
  mysqli_stmt_bind_param($stmt, "s", $like);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
} else {
  $result = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY id DESC");
}

$pesan = [
  "sukses"        => "Data berhasil disimpan.",
  "diubah"        => "Data berhasil diubah.",
  "tidak_berubah" => "Tidak ada perubahan data."
];
?>
<!DOCTYPE html>
<!--
  NIM          : 252520058
  Nama Lengkap : Rafi Kurnia Adzan
  Kelas        : TI B
-->
<html>
<head>
  <title>Data Mahasiswa</title>
  <style>
    body { font-family: Arial, sans-serif; }
    table { border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #333; padding: 6px 10px; }
    th { background-color: #f0f4f8; }
    .form-cari { margin: 10px 0; }
    .btn-cari {
      padding: 5px 12px;
      background-color: #2563eb;
      color: #fff;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .btn-reset {
      margin-left: 6px;
      color: #475569;
      text-decoration: none;
      font-size: 14px;
    }
    .btn-edit {
      display: inline-block;
      padding: 4px 10px;
      background-color: #f59e0b;
      color: #fff;
      text-decoration: none;
      border-radius: 4px;
      font-size: 13px;
      font-weight: bold;
    }
    .btn-edit:hover { background-color: #d97706; }
  </style>
</head>
<body>
  <h2>Daftar Mahasiswa</h2>

  <?php
  if (isset($_GET["status"]) && isset($pesan[$_GET["status"]])) {
    echo "<p><strong>" . $pesan[$_GET["status"]] . "</strong></p>";
  }
  ?>

  <form method="get" action="tampil.php" class="form-cari">
    <input type="text" name="cari" placeholder="Cari nama mahasiswa..." value="<?php echo htmlspecialchars($cari); ?>">
    <button type="submit" class="btn-cari">Cari</button>
    <?php if ($cari !== "") { ?>
      <a href="tampil.php" class="btn-reset">Reset</a>
    <?php } ?>
  </form>

  <table>
    <tr>
      <th>No</th>
      <th>NIM</th>
      <th>Nama</th>
      <th>Jurusan</th>
      <th>Angkatan</th>
      <th>Email</th>
      <th>Tanggal Lahir</th>
      <th>Aksi</th>
    </tr>
    <?php if (mysqli_num_rows($result) == 0) { ?>
      <tr>
        <td colspan="8" style="text-align:center;">Data tidak ditemukan.</td>
      </tr>
    <?php } else {
      $no = 1;
      while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $no++; ?></td>
          <td><?php echo htmlspecialchars($row["nim"]); ?></td>
          <td><?php echo htmlspecialchars($row["nama"]); ?></td>
          <td><?php echo htmlspecialchars($row["jurusan"]); ?></td>
          <td><?php echo $row["angkatan"]; ?></td>
          <td><?php echo htmlspecialchars($row["email"]); ?></td>
          <td><?php echo htmlspecialchars($row["tanggal_lahir"]); ?></td>
          <td><a class="btn-edit" href="form_ubah.php?id=<?php echo $row["id"]; ?>">Edit</a></td>
        </tr>
      <?php }
    } ?>
  </table>

  <p><a href="form_tambah.php">Tambah data</a></p>
</body>
</html>