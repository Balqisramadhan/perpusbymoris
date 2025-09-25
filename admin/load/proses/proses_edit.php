<?php
include("../../../koneksi.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = $conn->real_escape_string($_POST['id']);
    $kategori_id = $conn->real_escape_string($_POST['id_kategori']);

    if ($kategori_id == "14") {
        // ====== UPDATE KATALOG BUKU TEKS ======
        $judul_buku = $conn->real_escape_string($_POST['judul_buku']);
        $edisi      = $conn->real_escape_string($_POST['edisi']);
        $pengarang  = $conn->real_escape_string($_POST['pengarang']);
        $qr_code    = $conn->real_escape_string($_POST['qr_code']);
        $jumlah     = $conn->real_escape_string($_POST['jumlah']);
        $posisi     = $conn->real_escape_string($_POST['posisi']);

        $sql = "UPDATE katalog_buku_teks 
                SET judul_buku='$judul_buku', 
                    edisi='$edisi', 
                    pengarang='$pengarang', 
                    qr_code='$qr_code', 
                    jumlah='$jumlah', 
                    posisi='$posisi'
                WHERE id='$id'";

    } else {
        // ====== UPDATE SKRIPSI / BUKU BIASA ======
        $no_induk   = $conn->real_escape_string($_POST['no_induk']);
        $nim        = $conn->real_escape_string($_POST['nim']);
        $nama       = $conn->real_escape_string($_POST['nama']);
        $judul      = $conn->real_escape_string($_POST['judul']);
        $pembimbing = $conn->real_escape_string($_POST['pembimbing']);
        $tahun      = $conn->real_escape_string($_POST['tahun']);

        $sql = "UPDATE buku 
                SET no_induk='$no_induk',
                    nim='$nim',
                    nama='$nama',
                    judul='$judul',
                    pembimbing='$pembimbing',
                    tahun='$tahun'
                WHERE id='$id'";
    }

    if ($conn->query($sql) === TRUE) {
        // Redirect ke dashboard bila sukses
        header("Location: ../../index.php?page=buku&status=success");
        exit;
    } else {
        // Redirect ke dashboard bila error
        header("Location: ../../index.php?page=buku&status=error");
        exit;
    }
}
?>
