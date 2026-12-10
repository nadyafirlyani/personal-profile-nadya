<?php
include 'database/connection.php';

// Proses Tambah Data Portofolio
function tambahportofolio($portofolio)
{
    global $conn;

    $judul = htmlspecialchars($portofolio['judul'] ?? '');
    $deskripsi = htmlspecialchars($portofolio['deskripsi'] ?? '');

    $gambar = uploadGambar();
    if (!$gambar) {
        return 0;
    }

    $stmt = $conn->prepare("INSERT INTO `portofolio_section` (`judul`, `deskripsi`, `gambar`) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $judul, $deskripsi, $gambar);
    $stmt->execute();

    return $stmt->affected_rows;
}

function uploadGambar()
{
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        return false;
    }

    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiGambar, $ekstensiValid)) {
        echo "<script>alert('Format file harus JPG, JPEG, atau PNG!');</script>";
        return false;
    }

    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar maksimal 2MB!');</script>";
        return false;
    }

    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;
    $targetDir = dirname(__DIR__) . '/asset/img/';

    if (!move_uploaded_file($tmpName, $targetDir . $namaFileBaru)) {
        return false;
    }

    return $namaFileBaru;
}

function update($portofolio)
{
    global $conn;

    $id = (int) ($portofolio['id'] ?? 0);
    $judul = htmlspecialchars($portofolio['judul'] ?? '');
    $deskripsi = htmlspecialchars($portofolio['deskripsi'] ?? '');
    $gambarLama = htmlspecialchars($portofolio['gambarLama'] ?? '');

    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = uploadGambar();
        if (!$gambar) {
            return 0;
        }

        $pathGambarLama = dirname(__DIR__) . '/asset/img/' . $gambarLama;
        if (!empty($gambarLama) && file_exists($pathGambarLama) && is_file($pathGambarLama)) {
            unlink($pathGambarLama);
        }
    }

    $stmt = $conn->prepare("UPDATE `portofolio_section` SET `judul` = ?, `deskripsi` = ?, `gambar` = ? WHERE `id` = ?");
    $stmt->bind_param("sssi", $judul, $deskripsi, $gambar, $id);
    $stmt->execute();

    return $stmt->affected_rows;
}

function delete($id)
{
    global $conn;

    $id = (int) $id;

    $stmtSelect = $conn->prepare("SELECT `gambar` FROM `portofolio_section` WHERE `id` = ?");
    $stmtSelect->bind_param("i", $id);
    $stmtSelect->execute();
    $result = $stmtSelect->get_result();
    $portofolio = $result->fetch_assoc();

    $stmtDelete = $conn->prepare("DELETE FROM `portofolio_section` WHERE `id` = ?");
    $stmtDelete->bind_param("i", $id);
    $stmtDelete->execute();

    $affected = $stmtDelete->affected_rows;

    if ($affected > 0 && !empty($portofolio['gambar'])) {
        $pathGambar = dirname(__DIR__) . '/asset/img/' . $portofolio['gambar'];
        if (file_exists($pathGambar) && is_file($pathGambar)) {
            unlink($pathGambar);
        }
    }

    return $affected;
}