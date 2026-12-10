<?php
include __DIR__ . '/../database/connection.php';

function tambahAbout($About)
{
    global $conn;

    $judul = htmlspecialchars($About['judul']);
    $deskripsi = htmlspecialchars($About['deskripsi']);

    $gambar = uploadGambarAbout();
    if (!$gambar) {
        return false;
    }

    $query = "INSERT INTO `about_section` (judul, deskripsi, gambar)
              VALUES ('$judul', '$deskripsi', '$gambar')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function uploadGambarAbout()
{
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        return false;
    }

    $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];
    $ekstensiGambar = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    if (!in_array($ekstensiGambar, $ekstensiValid)) {
        echo "<script>alert('Format file harus JPG, JPEG, PNG, atau WEBP!');</script>";
        return false;
    }

    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar maksimal 2MB!');</script>";
        return false;
    }

    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;

    // Folder tujuan sesuai struktur folder kamu: admin/asset/img/
    move_uploaded_file($tmpName, __DIR__ . '/../asset/img/' . $namaFileBaru);

    return $namaFileBaru;
}

function updateAbout($About)
{
    global $conn;

    $id = htmlspecialchars($About['id']);
    $judul = htmlspecialchars($About['judul']);
    $deskripsi = htmlspecialchars($About['deskripsi']);
    $gambarLama = htmlspecialchars($About['gambarLama']);

    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = uploadGambarAbout();
        if (!$gambar) {
            return false;
        }

        $pathGambarLama = __DIR__ . '/../asset/img/' . $gambarLama;
        if (!empty($gambarLama) && file_exists($pathGambarLama) && is_file($pathGambarLama)) {
            unlink($pathGambarLama);
        }
    }

    $query = "UPDATE `about_section` SET
              judul = '$judul',
              deskripsi = '$deskripsi',
              gambar = '$gambar'
              WHERE id = '$id'";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function delete($id)
{
    global $conn;
    $idHapus = htmlspecialchars($id);

    // Ambil data gambar dari database
    $result = mysqli_query($conn, "SELECT * FROM about_section WHERE id = '$id'");
    $hero = mysqli_fetch_assoc($result);

    if ($hero) {
        $pathGambar = __DIR__ . '/../asset/img/' . $hero['gambar'];
        if (!empty($hero['gambar']) && file_exists($pathGambar) && is_file($pathGambar)) {
            unlink($pathGambar);
        }
    }

    mysqli_query($conn, "DELETE FROM about_section WHERE id = '$id'");

    return mysqli_affected_rows($conn);
}