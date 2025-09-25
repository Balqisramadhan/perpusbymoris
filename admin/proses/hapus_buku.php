<?php
include("../../koneksi.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? $conn->real_escape_string($_POST['id']) : '';

    if (!empty($id)) {
        // cek apakah id ada di katalog_buku_teks
        $cek = $conn->query("SELECT id FROM katalog_buku_teks WHERE id='$id' LIMIT 1");
        if ($cek && $cek->num_rows > 0) {
            $sql = "DELETE FROM katalog_buku_teks WHERE id='$id'";
        } else {
            $sql = "DELETE FROM buku WHERE id='$id'";
        }

        if ($conn->query($sql) === TRUE) {
            echo "success";
        } else {
            echo "error: " . $conn->error;
        }
    } else {
        echo "error: ID tidak ditemukan";
    }
}
