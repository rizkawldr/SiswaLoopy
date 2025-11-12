<?php
// panggil koneksi ke database
require_once "config/database.php";
?>

<div class="row">
  <div class="col-md-12">

    <!-- ALERT -->
    <?php
    if (empty($_GET['alert'])) {
      echo "";
    } elseif ($_GET['alert'] == 1) { ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
      <strong><i class="fas fa-check-circle"></i> Sukses!</strong> Data siswa berhasil disimpan.
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
      </button>
      </div>
    <?php
    } elseif ($_GET['alert'] == 2) { ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
      <strong><i class="fas fa-check-circle"></i> Sukses!</strong> Data siswa berhasil diubah.
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
      </button>
      </div>
    <?php
    } elseif ($_GET['alert'] == 3) { ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
      <strong><i class="fas fa-check-circle"></i> Sukses!</strong> Data siswa berhasil dihapus.
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
      </button>
      </div>
    <?php
    } elseif ($_GET['alert'] == 4) { ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <strong><i class="fas fa-exclamation-triangle"></i> Gagal!</strong> Upload foto gagal.
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
      </button>
      </div>
    <?php
    } elseif ($_GET['alert'] == 5) { ?>
      <div class="alert alert-warning alert-dismissible fade show" role="alert">
      <strong><i class="fas fa-exclamation-triangle"></i> Gagal!</strong> Ukuran file foto lebih dari 1 Mb.
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
      </button>
      </div>
    <?php
    } elseif ($_GET['alert'] == 6) { ?>
      <div class="alert alert-warning alert-dismissible fade show" role="alert">
      <strong><i class="fas fa-exclamation-triangle"></i> Gagal!</strong> Tipe file foto tidak sesuai (*.jpg / *.png).
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
      </button>
      </div>
    <?php } ?>

    <!-- KARTU TABEL DATA -->
    <div class="card">
    <div class="card-header bg-primary text-white">
    <i class="fas fa-table"></i> Data Siswa
    <a class="btn btn-success btn-sm float-right" href="index.php?page=tambah">
    <i class="fas fa-plus-circle"></i> Tambah
    </a>
    </div>

      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead class="thead-light">
              <tr class="text-center">
                <th>No.</th>
                <th>Foto</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Tempat, Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>Agama</th>
                <th>Alamat</th>
                <th>No. HP</th>
                <th>Aksi</th>
                </tr>
                </thead>

              <tbody>
              <?php
              $no = 1;
              $query = mysqli_query($db, "SELECT * FROM tbl_siswa ORDER BY nis ASC")
                        or die('Query Error: ' . mysqli_error($db));

              while ($data = mysqli_fetch_assoc($query)) { ?>
                  <tr>
                  <td width="30" class="text-center"><?php echo $no; ?></td>
                  <td width="70" class="text-center">
                  <img class="img-fluid rounded" src="foto/<?php echo $data['foto']; ?>" width="50">
                  </td>
                  <td width="80"><?php echo $data['nis']; ?></td>
                  <td width="150"><?php echo $data['nama']; ?></td>
                  <td width="180"><?php echo $data['tempat_lahir']; ?>, <?php echo date('d-m-Y', strtotime($data['tanggal_lahir'])); ?></td>
                  <td width="100"><?php echo $data['jenis_kelamin']; ?></td>
                  <td width="80"><?php echo $data['agama']; ?></td>
                  <td width="200"><?php echo $data['alamat']; ?></td>
                  <td width="100"><?php echo $data['no_hp']; ?></td>
                  <td width="100" class="text-center">
                  <a href="index.php?page=ubah&nis=<?php echo $data['nis']; ?>" class="btn btn-warning btn-sm" title="Ubah">
                  <i class="fas fa-edit"></i>
                  </a>
                  <a href="proses_hapus.php?nis=<?php echo $data['nis']; ?>" class="btn btn-danger btn-sm"
                       title="Hapus" onclick="return confirm('Yakin ingin menghapus data <?php echo $data['nama']; ?>?')">
                  <i class="fas fa-trash"></i>
                  </a>
                  </td>
                  </tr>
              <?php
              $no++;
              }
              ?>
            </tbody>
            </table>
            </div>
            </div>
            </div>

            </div>
            </div>
