<?php
require '../../../vendor/autoload.php'; // Composer autoload
use PhpOffice\PhpSpreadsheet\IOFactory;

include("../../../koneksi.php");

// Ambil kategori dari form
$kategori_id = (int) $_POST['id_kategori'];


// Upload file Excel
$inputFileName = $_FILES['file_excel']['tmp_name'];
$spreadsheet   = IOFactory::load($inputFileName);
$sheet         = $spreadsheet->getActiveSheet();
$data          = $sheet->toArray(null, true, true, true);

$firstRow = true;

// Jika kategori KATALOG BUKU TEKS
if ($kategori_id == 14) {


// variabel untuk simpan nilai baris sebelumnya
$last_judul_buku = '';
$last_edisi      = '';
$last_pengarang  = '';
$last_qr_code    = '';
$last_jumlah     = 0;
$last_posisi     = '';

foreach ($data as $row) {
    if ($firstRow) {
        $firstRow = false;
        continue;
    }

    $judul_buku = trim($row['A']) !== '' ? $conn->real_escape_string($row['A']) : $last_judul_buku;
    $edisi      = trim($row['B']) !== '' ? $conn->real_escape_string($row['B']) : $last_edisi;
    $pengarang  = trim($row['C']) !== '' ? $conn->real_escape_string($row['C']) : $last_pengarang;
    $qr_code    = trim($row['D']) !== '' ? $conn->real_escape_string($row['D']) : $last_qr_code;
    $jumlah     = trim($row['E']) !== '' ? (int) $row['E'] : $last_jumlah;
    $posisi     = trim($row['F']) !== '' ? $conn->real_escape_string($row['F']) : $last_posisi;

    // update nilai terakhir untuk baris berikutnya
    $last_judul_buku = $judul_buku;
    $last_edisi      = $edisi;
    $last_pengarang  = $pengarang;
    $last_qr_code    = $qr_code;
    $last_jumlah     = $jumlah;
    $last_posisi     = $posisi;

    $sql = "INSERT INTO katalog_buku_teks (judul_buku, edisi, pengarang, qr_code, jumlah, posisi)
            VALUES ('$judul_buku', '$edisi', '$pengarang', '$qr_code', $jumlah, '$posisi')";
    if (!$conn->query($sql)) {
        echo "Error: " . $conn->error . "<br>";
    }
}

} else {
    // Import ke tabel buku biasa
    $last_no_induk = '';
    $last_nim = '';
    $last_nama = '';
    $last_judul = '';
    $last_tahun = '';

    foreach ($data as $row) {
        if ($firstRow) {
            $firstRow = false;
            continue;
        }

        $no_induk   = trim($row['A']) !== '' ? $conn->real_escape_string($row['A']) : $last_no_induk;
        $nim        = trim($row['B']) !== '' ? $conn->real_escape_string($row['B']) : $last_nim;
        $nama       = trim($row['C']) !== '' ? $conn->real_escape_string($row['C']) : $last_nama;
        $judul      = trim($row['D']) !== '' ? $conn->real_escape_string($row['D']) : $last_judul;
        $pembimbing = $conn->real_escape_string($row['E']);
        $tahun      = trim($row['F']) !== '' ? $conn->real_escape_string($row['F']) : $last_tahun;

        $last_no_induk = $no_induk;
        $last_nim      = $nim;
        $last_nama     = $nama;
        $last_judul    = $judul;
        $last_tahun    = $tahun;

        $sql = "INSERT INTO buku (no_induk, nim, nama, judul, pembimbing, tahun, kategori_id)
                VALUES ('$no_induk', '$nim', '$nama', '$judul', '$pembimbing', '$tahun', $kategori_id)";
        $conn->query($sql);
    }
}

echo "Data berhasil diimpor!";
