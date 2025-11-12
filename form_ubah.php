<?php
// panggil file koneksi database
require_once "config/database.php";

// ambil data dari URL
if (isset($_GET['nis'])) {
  $nis = $_GET['nis'];

  // query data siswa
  $query = mysqli_query($db, "SELECT * FROM tbl_siswa WHERE nis='$nis'")
            or die('Query Error: ' . mysqli_error($db));
  $data = mysqli_fetch_assoc($query);
  }
  ?>

  <div class="row">
  <div class="col-md-12">
  <div class="card">
  <div class="card-header bg-warning text-white">
  <i class="fas fa-user-edit"></i> Ubah Data Siswa
  </div>

  <div class="card-body">
  <form class="needs-validation" action="proses_ubah.php" method="post" enctype="multipart/form-data" novalidate>
  <div class="form-row">

  <div class="form-group col-md-3">
  <label>NIS</label>
  <input type="text" class="form-control" name="nis" value="<?php echo $data['nis']; ?>" readonly>
  </div>

  <div class="form-group col-md-5">
  <label>Nama Siswa</label>
  <input type="text" class="form-control" name="nama" maxlength="50"
                     value="<?php echo $data['nama']; ?>"
                     onKeyPress="return goodchars(event,'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ ',this)" required>
  <div class="invalid-feedback">Nama siswa tidak boleh kosong.</div>
  </div>

  <div class="form-group col-md-4">
  <label>Tempat Lahir</label>
  <input type="text" class="form-control" name="tempat_lahir" maxlength="30"
                     value="<?php echo $data['tempat_lahir']; ?>"
                     onKeyPress="return goodchars(event,'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ ',this)" required>
  <div class="invalid-feedback">Tempat lahir tidak boleh kosong.</div>
  </div>

  <div class="form-group col-md-3">
  <label>Tanggal Lahir</label>
  <input type="text" class="form-control date-picker" name="tanggal_lahir"
                     value="<?php echo date('d-m-Y', strtotime($data['tanggal_lahir'])); ?>" autocomplete="off" required>
  <div class="invalid-feedback">Tanggal lahir tidak boleh kosong.</div>
  </div>

  <div class="form-group col-md-3">
  <label>Jenis Kelamin</label>
  <select class="form-control" name="jenis_kelamin" autocomplete="off" required>
        <option value="<?php echo $data['jenis_kelamin']; ?>"><?php echo $data['jenis_kelamin']; ?></option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
        </select>
        </div>

  <div class="form-group col-md-3">
  <label>Agama</label>
  <select class="form-control" name="agama" autocomplete="off" required>
        <option value="<?php echo $data['agama']; ?>"><?php echo $data['agama']; ?></option>
        <option value="Islam">Islam</option>
        <option value="Kristen">Kristen</option>
        <option value="Katholik">Katholik</option>
        <option value="Hindu">Hindu</option>
        <option value="Budha">Buddha</option>
        </select>
        </div>

 <div class="form-group col-md-9">
 <label>Alamat</label>
 <textarea class="form-control" rows="2" name="alamat" maxlength="100" required><?php echo $data['alamat']; ?></textarea>
 </div>

 <div class="form-group col-md-3">
 <label>No. HP</label>
 <input type="text" class="form-control" name="no_hp" maxlength="13"
                     value="<?php echo $data['no_hp']; ?>"
                     onKeyPress="return goodchars(event,'0123456789',this)" required>
 </div>

 <div class="form-group col-md-4">
 <label>Foto</label>
 <input type="file" class="form-control-file" id="foto" name="foto" onchange="return validasiFile()">
 <div id="imagePreview">
 <img class="foto-preview" src="foto/<?php echo $data['foto']; ?>">
 </div>
 </div>

 </div>

 <div class="form-group col-md-12 mt-3">
 <input type="submit" class="btn btn-primary" name="simpan" value="Simpan">
 <a class="btn btn-secondary" href="index.php">Batal</a>
 </div>
 </form>
 </div>
 </div>
 </div>
 </div>
