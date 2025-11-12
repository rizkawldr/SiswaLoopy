<?php
// panggil file koneksi database
require_once "config/database.php";
?>

<div class="row">
<div class="col-md-12">
<div class="card">
<div class="card-header bg-primary text-white">
<i class="fas fa-user-plus"></i> Tambah Data Siswa
</div>

<div class="card-body">
<form class="needs-validation" action="proses_simpan.php" method="post" enctype="multipart/form-data" novalidate>
<div class="form-row">
            
<div class="form-group col-md-3">
<label>NIS</label>
<input type="text" class="form-control" name="nis" maxlength="8"
                     onKeyPress="return goodchars(event,'0123456789',this)" required>
<div class="invalid-feedback">NIS tidak boleh kosong.</div>
</div>

<div class="form-group col-md-5">
<label>Nama Siswa</label>
<input type="text" class="form-control" name="nama" maxlength="50"
                     onKeyPress="return goodchars(event,'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ ',this)" required>
<div class="invalid-feedback">Nama siswa tidak boleh kosong.</div>
</div>

<div class="form-group col-md-4">
<label>Tempat Lahir</label>
<input type="text" class="form-control" name="tempat_lahir" maxlength="30"
                     onKeyPress="return goodchars(event,'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ ',this)" required>
<div class="invalid-feedback">Tempat lahir tidak boleh kosong.</div>
</div>

<div class="form-group col-md-3">
<label>Tanggal Lahir</label>
<input type="text" class="form-control date-picker" name="tanggal_lahir" autocomplete="off" required>
<div class="invalid-feedback">Tanggal lahir tidak boleh kosong.</div>
</div>

            <div class="form-group col-md-3">
            <label>Jenis Kelamin</label>
            <select class="form-control" name="jenis_kelamin" autocomplete="off" required>
                <option value=""></option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
                </select>
                <div class="invalid-feedback">Jenis kelamin tidak boleh kosong.</div>
                </div>

            <div class="form-group col-md-3">
            <label>Agama</label>
            <select class="form-control" name="agama" autocomplete="off" required>
                <option value=""></option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Katholik">Katholik</option>
                <option value="Hindu">Hindu</option>
                <option value="Budha">Budha</option>
                </select>
                <div class="invalid-feedback">Agama tidak boleh kosong.</div>
                </div>

            <div class="form-group col-md-9">
            <label>Alamat</label>
            <textarea class="form-control" rows="2" name="alamat" maxlength="100" required></textarea>
            <div class="invalid-feedback">Alamat tidak boleh kosong.</div>
            </div>

              <div class="form-group col-md-3">
              <label>No. HP</label>
              <input type="text" class="form-control" name="no_hp" maxlength="13"
                     onKeyPress="return goodchars(event,'0123456789',this)" required>
              <div class="invalid-feedback">No. HP tidak boleh kosong.</div>
              </div>

              <div class="form-group col-md-4">
              <label>Foto</label>
              <input type="file" class="form-control-file" id="foto" name="foto" onchange="return validasiFile()" required>
              <div class="invalid-feedback">Foto tidak boleh kosong.</div>
              <div id="imagePreview"><img class="foto-preview" src="foto/default.png"></div>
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
