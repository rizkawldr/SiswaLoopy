<?php
// panggil file koneksi database
require_once "config/database.php";

// cek apakah tombol simpan ditekan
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

  // jika foto diubah
  if (!empty($_FILES['foto']['name'])) {
    $nama_file   = $_FILES['foto']['name'];
    $tmp_file    = $_FILES['foto']['tmp_name'];
    $path        = "foto/" . $nama_file;
    $tipe_file   = pathinfo($path, PATHINFO_EXTENSION);
    $ukuran_file = $_FILES['foto']['size'];

    // cek tipe file
    if ($tipe_file == "jpg" || $tipe_file == "jpeg" || $tipe_file == "png") {
       // cek ukuran file (maks 1 MB)
       if ($ukuran_file <= 1000000) {
        // ambil foto lama
        $query_foto = mysqli_query($db, "SELECT foto FROM tbl_siswa WHERE nis='$nis'")
                        or die('Query Error: ' . mysqli_error($db));
        $data_foto = mysqli_fetch_assoc($query_foto);
        $foto_lama = $data_foto['foto'];

        // hapus foto lama (kecuali default)
        if ($foto_lama != "default.png") {
          unlink("foto/$foto_lama");
        }

        // upload foto baru
        if (move_uploaded_file($tmp_file, $path)) {
          // update data siswa dengan foto baru
          $query = mysqli_query($db, "UPDATE tbl_siswa SET
                                      nama='$nama',
                                      tempat_lahir='$tempat_lahir',
                                      tanggal_lahir='$tgl',
                                      jenis_kelamin='$jenis_kelamin',
                                      agama='$agama',
                                      alamat='$alamat',
                                      no_hp='$no_hp',
                                      foto='$nama_file'
                                      WHERE nis='$nis'")
                    or die('Query Error: ' . mysqli_error($db));

          if ($query) {
            header("location: index.php?alert=2");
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
    // jika foto tidak diubah
    $query = mysqli_query($db, "UPDATE tbl_siswa SET
                                nama='$nama',
                                tempat_lahir='$tempat_lahir',
                                tanggal_lahir='$tgl',
                                jenis_kelamin='$jenis_kelamin',
                                agama='$agama',
                                alamat='$alamat',
                                no_hp='$no_hp'
                                WHERE nis='$nis'")
              or die('Query Error: ' . mysqli_error($db));

    if ($query) {
      header("location: index.php?alert=2");
    }
  }
}
?>
