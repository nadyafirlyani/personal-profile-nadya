<section id="contact" class="contact section">
    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>Hubungi saya📞</h2>
        <p>
            Informasi alamat, nomor telepon, email, serta formulir untuk mengirimkan pesan langsung kepada saya.
        </p>
    </div>
  

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="info-wrap" data-aos="fade-up" data-aos-delay="200">
            <div class="row gy-5">
                <div class="col-lg-4">
                    <div class="info-item d-flex align-items-center">
                        <i class="bi bi-geo-alt flex-shrink-0"></i>
                        <div>
                            <h3>Alamat</h3>
                            <p>Purwosari,Gunungkidul</p>
                        </div>
                    </div>
                </div>
    

                <div class="col-lg-4">
                    <div class="info-item d-flex align-items-center">
                        <i class="bi bi-telephone flex-shrink-0"></i>
                        <div>
                            <h3>No tlp<br /></h3>
                            <p>+0882-0059-66134</p>
                        </div>
                    </div>
                </div>
               
                <div class="col-lg-4">
                    <div class="info-item d-flex align-items-center">
                        <i class="bi bi-envelope flex-shrink-0"></i>
                        <div>
                            <h3>Email</h3>
                            <p>nadiadwi0604@gmail.com</p>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        <?php
        require 'visitor/function/ContactFunction.php';

        if (isset($_POST['submit'])) {
            if (tambah($_POST) > 0) {
                echo "<script>
                alert('Data berhasil ditambahkan!');
                document.location.href = 'index.php';
              </script>";
            } else {
                echo "<script>alert('Data gagal ditambahkan!');</script>";
            }
        }
        ?>
        <form
            method="post"
            class="card from-control">
            <div class="row gy-4">
                <div class="col-md-6">
                    <input
                        type="text"
                        class="form-control"
                        name="nama_pengirim"
                        id="nama_pengirim"
                        placeholder="Your Name"
                        required="" />
                </div>

                <div class="col-md-6">
                    <input
                        type="text"
                        class="form-control"
                        name="email_pengirim"
                        id="email_pengirim"
                        placeholder="Your Email"
                        required="" />
                </div>

                <div class="col-md-12">
                    <input
                        type="text"
                        class="form-control"
                        name="subjek"
                        id="subjek"
                        placeholder="Subject"
                        required="" />
                </div>

                <div class="col-md-12">
                    <textarea
                        class="form-control"
                        name="pesan"
                        id="pesan"
                        rows="6"
                        placeholder="Message"
                        required=""></textarea>
                </div>

                <div class="col-md-12 text-center">

                </div>

                <button type="submit" name="submit">Send Message</button>
            </div>
    </div>
    </form>
    </div>
</section>