<div class="container-fluid px-3 px-lg-4 py-4">
    <div class="page-heading">
        <div class="page-heading-copy">
            <span class="page-icon"><i class="bi bi-ui-checks-grid" aria-hidden="true"></i></span>
            <div>
                <p class="eyebrow mb-1">Edit / Tambah Data</p>
                <h1 class="h3 mb-1">About Section</h1>
                <p class="text-muted mb-0">Form data untuk about section</p>
            </div>
        </div>
    </div>

    <section class="row g-3">
        <div class="col-12 col-xl-12">
            <?php
            require 'function/AboutFunction.php';

            $data = [
                'id' => '',
                'judul' => '',
                'deskripsi' => '',
                'gambar' => ''
            ];

            if (isset($_GET['id']) && $_GET['id'] !== '') {
                $id = (int) $_GET['id'];
                $stmt = $conn->prepare("SELECT id, judul, deskripsi, gambar FROM about_section WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($row = $result->fetch_assoc()) {
                    $data = $row;
                }
            }

            if (isset($_POST['submit'])) {
                $hasil = !empty($_POST['id']) ? updateAbout($_POST) : tambahAbout($_POST);
                if ($hasil > 0) {
                    echo "<script>
                        alert('Data berhasil diproses!');
                        document.location.href = 'index.php?page=about';
                    </script>";
                } else {
                    echo "<script>alert('Data gagal diproses!');</script>";
                }
            }
            ?>
            <form class="panel needs-validation" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= htmlspecialchars($data['id'] ?? '') ?>">
                <input type="hidden" name="gambarLama" value="<?= htmlspecialchars($data['gambar'] ?? '') ?>">

                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label" for="judul">Judul</label>
                        <input class="form-control" id="judul" type="text" name="judul" required value="<?= htmlspecialchars($data['judul'] ?? '') ?>">
                        <div class="invalid-feedback">Judul wajib diisi.</div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label" for="deskripsi">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?= htmlspecialchars($data['deskripsi'] ?? '') ?></textarea>
                        <div class="invalid-feedback">Deskripsi wajib diisi.</div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label" for="gambar">Gambar</label>
                        <?php if (!empty($data['gambar'])): ?>
                            <div class="mb-2">
                                <img src="asset/img/<?= $data['gambar'] ?>" alt="<?= ($data['judul'] ?? '') ?>" style="width: 200px; height: auto;">
                            </div>
                        <?php endif; ?>
                        <input class="form-control" id="gambar" name="gambar" type="file" <?= empty($data['gambar']) ? 'required' : '' ?>>
                        <div class="invalid-feedback">Gambar wajib diinput.</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-primary" type="submit" name="submit">
                        <i class="bi bi-send" aria-hidden="true"></i> Submit Form
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>