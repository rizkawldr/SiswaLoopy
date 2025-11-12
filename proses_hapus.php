<?php
// panggil file koneksi database
require_once "config/database.php";

// cek apakah parameter nis dikirim
if (isset($_GET['nis'])) {
  $nis = $_GET['nis'];

  // ambil nama file foto dari database
  $query = mysqli_query($db, "SELECT foto FROM tbl_siswa WHERE nis='$nis'")
            or die('Query Error: ' . mysqli_error($db));
  $data = mysqli_fetch_assoc($query);
  $foto = $data['foto'];

  // hapus data siswa berdasarkan NIS
  $delete = mysqli_query($db, "DELETE FROM tbl_siswa WHERE nis='$nis'")
              or die('Query Error: ' . mysqli_error($db));

  // jika berhasil hapus data
  if ($delete) {
    // hapus juga file fotonya (jika bukan default.png)
    if ($foto != "default.png") {
      unlink("foto/$foto");
    }

    header("location: index.php?alert=3");
  }
}
?>
