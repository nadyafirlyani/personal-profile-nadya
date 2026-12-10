<?php
require_once __DIR__ . '/../../function/AboutFunction.php';

if (isset($_POST['submit_about'])) {
    if (tambahAbout($_POST) > 0) {
        echo "<script>
                alert('Data About berhasil ditambahkan!');
                document.location.href = 'index.php?page=about';
              </script>";
    } else {
        echo "<script>
                alert('Data About gagal ditambahkan!');
              </script>";
    }
}
?>

<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-ui-checks-grid" aria-hidden="true"></i></span>
      <div>
        <p class="eyebrow mb-1">About</p>
        <h1 class="h3 mb-1">Tambah Data About</h1>
        <p class="text-muted mb-0">Kelola informasi judul, deskripsi, dan gambar halaman About.</p>
      </div>
    </div>
  </div>

  <section class="row g-3">
    <div class="col-12 col-xl-8">
      <form class="panel needs-validation" action="" method="POST" enctype="multipart/form-data" novalidate>
        <div class="panel-header">
          <div>
            <h2 class="h5 mb-1 section-title"><i class="bi bi-card-text" aria-hidden="true"></i><span>Form About</span></h2>
            <p class="text-muted mb-0">Lengkapi data di bawah ini lalu klik Submit Form.</p>
          </div>
        </div>

        <div class="row g-3">
          <div class="col-12">
            <label class="form-label" for="formJudul">Judul</label>
            <input class="form-control" id="formJudul" name="judul" type="text" placeholder="Masukkan judul About" required>
            <div class="invalid-feedback">Judul wajib diisi.</div>
          </div>

          <div class="col-12">
            <label class="form-label" for="formDeskripsi">Deskripsi</label>
            <textarea class="form-control" id="formDeskripsi" name="deskripsi" rows="5" placeholder="Masukkan deskripsi About" required></textarea>
            <div class="invalid-feedback">Deskripsi wajib diisi.</div>
          </div>

          <div class="col-12">
            <label class="form-label" for="formGambar">Gambar</label>
            <input class="form-control" id="formGambar" name="gambar" type="file" accept=".jpg,.jpeg,.png,.webp" required>
            <div class="form-text">Format: JPG, JPEG, PNG, atau WEBP (maksimal 2MB).</div>
            <div class="invalid-feedback">Gambar wajib dipilih.</div>
          </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
          <a class="btn btn-secondary" href="index.php?page=about">Batal</a>
          <button class="btn btn-primary" type="submit" name="submit_about">
            <i class="bi bi-send" aria-hidden="true"></i> Submit Form
          </button>
        </div>
      </form>
    </div>
  </section>
</div>