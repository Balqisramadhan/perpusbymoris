<?php
include("../../../koneksi.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_kategori = (int) $_POST['id_kategori'];

    if ($id_kategori === 14) {
        // =========================
        // 📚 FORM KATALOG BUKU TEKS
        // =========================
        $judul_buku = $conn->real_escape_string($_POST['judul_buku']);
        $edisi      = $conn->real_escape_string($_POST['edisi']);
        $pengarang  = $conn->real_escape_string($_POST['pengarang']);
        $qr_code    = $conn->real_escape_string($_POST['qr_code']);
        $jumlah     = (int) $_POST['jumlah'];
        $posisi     = $conn->real_escape_string($_POST['posisi']);

        // Debug alert
        $pesan = "Kategori : $id_kategori\n"
            . "Judul    : $judul_buku\n"
            . "Edisi    : $edisi\n"
            . "Pengarang: $pengarang\n"
            . "QR Code  : $qr_code\n"
            . "Jumlah   : $jumlah\n"
            . "Posisi   : $posisi";
        echo "<script>alert(`$pesan`);</script>";

        $sql = "INSERT INTO katalog_buku_teks (judul_buku, edisi, pengarang, qr_code, jumlah, posisi)
                VALUES ('$judul_buku', '$edisi', '$pengarang', '$qr_code', $jumlah, '$posisi')";
    } else {
        // =========================
        // 📚 FORM SKRIPSI / BUKU UMUM
        // =========================
        $no_induk   = $conn->real_escape_string($_POST['no_induk']);
        $nim        = $conn->real_escape_string($_POST['nim']);
        $nama       = $conn->real_escape_string($_POST['nama']);
        $judul      = $conn->real_escape_string($_POST['judul']);
        $pembimbing = $conn->real_escape_string($_POST['pembimbing']);
        $tahun      = (int) $_POST['tahun'];

        // Debug alert
        $pesan = "Kategori   : $id_kategori\n"
            . "No. Induk  : $no_induk\n"
            . "NIM        : $nim\n"
            . "Nama       : $nama\n"
            . "Judul      : $judul\n"
            . "Pembimbing : $pembimbing\n"
            . "Tahun      : $tahun";
        echo "<script>alert(`$pesan`);</script>";

        $sql = "INSERT INTO buku (kategori_id, no_induk, nim, nama, judul, pembimbing, tahun)
                VALUES ($id_kategori, '$no_induk', '$nim', '$nama', '$judul', '$pembimbing', $tahun)";
    }

    // Eksekusi query
    if (isset($sql) && $conn->query($sql) === TRUE) {
        echo "<script>
        alert('Data berhasil ditambahkan!');
        window.location='http://localhost/perpus/admin/index.php?page=buku';
    </script>";
    } else {
        echo "<script>
        alert('Error: " . addslashes($conn->error) . "');
        window.location='http://localhost/perpus/admin/index.php?page=buku';
    </script>";
    }
}
