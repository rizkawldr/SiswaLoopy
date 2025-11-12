<?php
// panggil file koneksi database
require_once "config/database.php";

// cek apakah tombol simpan diklik
if (isset($_POST['simpan'])) {
  // ambil data hasil submit dari form
  $nis            = mysqli_real_escape_string($db, trim($_POST['nis']));
  $nama           = mysqli_real_escape_string($db, trim($_POST['nama']));
  $tempat_lahir   = mysqli_real_escape_string($db, trim($_POST['tempat_lahir']));
  $tanggal_lahir  = mysqli_real_escape_string($db, trim($_POST['tanggal_lahir']));
  $tgl            = date('Y-m-d', strtotime($tanggal_lahir));
  $jenis_kelamin  = mysqli_real_escape_string($db, trim($_POST['jenis_kelamin']));
  $agama          = mysqli_real_escape_string($db, trim($_POST['agama']));
  $alamat         = mysqli_real_escape_string($db, trim($_POST['alamat']));
  $no_hp          = mysqli_real_escape_string($db, trim($_POST['no_hp']));

  // jika ada file foto yang diupload
  if (!empty($_FILES['foto']['name'])) {
    $nama_file   = $_FILES['foto']['name'];
    $tmp_file    = $_FILES['foto']['tmp_name'];
    $path        = "foto/" . $nama_file;
    $tipe_file   = pathinfo($path, PATHINFO_EXTENSION);
    $ukuran_file = $_FILES['foto']['size'];

    // cek tipe file
    if ($tipe_file == "jpg" || $tipe_file == "jpeg" || $tipe_file == "png") {
      // cek ukuran file (maks 1 Mb)
      if ($ukuran_file <= 1000000) {
        // pindahkan file ke folder foto
        if (move_uploaded_file($tmp_file, $path)) {
          // simpan data ke database
          $query = mysqli_query($db, "INSERT INTO tbl_siswa (nis, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, alamat, no_hp, foto, created_date)
                                      VALUES ('$nis', '$nama', '$tempat_lahir', '$tgl', '$jenis_kelamin', '$agama', '$alamat', '$no_hp', '$nama_file', NOW())")
                    or die('Ada kesalahan pada query insert : ' . mysqli_error($db));

          if ($query) {
            header("location: index.php?alert=1");
          }
        } else {
          header("location: index.php?alert=4");
        }
      } else {
        header("location: index.php?alert=5");
      }
    } else {
      header("location: index.php?alert=6");
    }
  } else {
    // jika tidak ada foto diupload, simpan tanpa foto
    $query = mysqli_query($db, "INSERT INTO tbl_siswa (nis, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, alamat, no_hp, foto, created_date)
                                VALUES ('$nis', '$nama', '$tempat_lahir', '$tgl', '$jenis_kelamin', '$agama', '$alamat', '$no_hp', 'default.png', NOW())")
              or die('Ada kesalahan pada query insert : ' . mysqli_error($db));

    if ($query) {
      header("location: index.php?alert=1");
    }
  }
}
?>
