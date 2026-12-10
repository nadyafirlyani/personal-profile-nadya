<!DOCTYPE html>
<html lang="en">

<?php include('partials/head.php') ?>

<body>
    <div class="admin-shell">
        <!-- Sidebar Start -->
        <?php include('components/sidebar.php') ?>
        <!-- Sidebar End -->

        <div class="admin-main">
            <!-- Header Start -->
            <?php include('components/header.php') ?>
            <!-- Header End -->

            <main class="dashboard-content">
                <?php
                $page = isset($_GET['page']) ? $_GET['page'] : "dashboard";
                // Fungsinya untuk mengubah halaman inti admin
                switch ($page) {
                    // Menamai halaman inti admin
                    // dashboard
                    case 'dashboard':
                        // halaman yang dibuka
                        include 'pages/dashboard.php';
                        // menahan unlimited looping
                        break;
                        // About page
                        case 'about':
                            include 'pages/about/about.php';
                            break;
                            case 'about-tambah' :
                                include 'pages/about/tambah.php';
                                break;
                                case 'about_update' :
                                include 'pages/about/update.php';
                                break;
                          //contact page
                          case 'contact' :
                            include 'pages/contact/contact.php';
                            break;  
                            // hero page
                            case 'hero' :
                                include 'pages/hero/hero.php';
                                break;
                                case 'hero-tambah':
                                    include 'pages/hero/tambah.php';
                                    break;
                                    case 'hero-update':
                                        include 'pages/hero/update.php';
                                        break;
                                // portofolio page
                                case 'portofolio' :
                                    include 'pages/portofolio/portofolio.php';
                                    break;
                                case 'portofolio-tambah':
                                    include 'pages/portofolio/tambah.php';
                                    break ;
                                    case 'portofolio_update':
                                    include 'pages/portofolio/update.php';
                                    break ;
                }
                ?>
            </main>

            <!-- Footer Start -->
            <?php include('components/footer.php') ?>
            <!-- Footer End -->
        </div>
    </div>

    <!-- Script Start -->
    <?php include('partials/script.php') ?>
    <!-- Script End -->
</body>

</html>