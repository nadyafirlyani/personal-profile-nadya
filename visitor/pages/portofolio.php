<section id="portfolio" class="portfolio section">
    <div class="container section-title" data-aos="fade-up">
        <h2>Tentang saya👩🏻‍💻</h2>
        <p>
            Dokumentasi kegiatan dan sertifikat/ijazah yang telah diikuti selama masa sekolah.
        </p>
    </div>

    <div class="container">
        <div
            class="isotope-layout"
            data-default-filter="*"
            data-layout="masonry"
            data-sort="original-order">
            
            <ul
                class="portfolio-filters isotope-filters"
                data-aos="fade-up"
                data-aos-delay="100">
                <li data-filter="*" class="filter-active">All</li>
                <li data-filter=".filter-app">Kegiatan</li>
                <li data-filter=".filter-product">Sertifikat &amp; Ijazah</li>
                <li data-filter=".filter-branding">Organisasi</li>
                <li data-filter=".filter-books">Dokumen</li>
            </ul>

            <?php
            include 'visitor/database/connection.php';
            $data = mysqli_query($conn, "SELECT * FROM portofolio_section");
            ?>

            <!-- Pembungkus ROW diletakkan DI LUAR while agar gambar berjejer ke samping -->
            <div
                class="row gy-4 isotope-container"
                data-aos="fade-up"
                data-aos-delay="200">
                
                <?php while ($row = mysqli_fetch_assoc($data)) : ?>
                    <?php 
                    // Menyesuaikan nama kolom database (sesuaikan jika nama kolom di tabelmu berbeda)
                    $gambar    = htmlspecialchars($row['gambar']);
                    $judul     = htmlspecialchars($row['judul'] ?? 'Kegiatan Paskibra');
                    $deskripsi = htmlspecialchars($row['deskripsi'] ?? 'Dokumentasi kegiatan bersama anggota Paskibra');
                    $kategori  = htmlspecialchars($row['kategori'] ?? 'filter-app'); // contoh isi di DB: filter-app atau filter-product
                    ?>

                    <div class="col-lg-4 col-md-6 portfolio-item isotope-item <?= $kategori ?>">
                        <div class="portfolio-content h-100">
                            <img
                                src="admin/asset/img/<?= $gambar ?>"
                                class="img-fluid"
                                alt="<?= $judul ?>" />
                            <div class="portfolio-info">
                                <h4><?= $judul ?></h4>
                                <p><?= $deskripsi ?></p>
                                <!-- Link zoom diarahkan ke gambar yang sama dari database -->
                                <a
                                    href="admin/asset/img/<?= $gambar ?>"
                                    title="<?= $judul ?>"
                                    data-gallery="portfolio-gallery-app"
                                    class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                                <a
                                    href="portfolio-details.php?id=<?= $row['id'] ?? '' ?>"
                                    title="More Details"
                                    class="details-link"><i class="bi bi-link-45deg"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>

            </div><!-- End Portfolio Container -->
        </div>
    </div>
</section>