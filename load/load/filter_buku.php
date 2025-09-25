<?php
include("../../koneksi.php");

$kategori_id = isset($_GET['kategori_id']) ? $conn->real_escape_string($_GET['kategori_id']) : '';
$keyword     = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// cek apakah kategori yg dipilih "KATALOG BUKU TEKS"
$is_katalog_teks = false;
if (!empty($kategori_id)) {
    $cek = $conn->query("SELECT nama_kategori FROM kategori WHERE id = '$kategori_id' LIMIT 1");
    if ($cek && $cek->num_rows > 0) {
        $rowKategori = $cek->fetch_assoc();
        if (strtoupper($rowKategori['nama_kategori']) == "KATALOG-BUKU-TEKS") {
            $is_katalog_teks = true;
        }
    }
}

if ($is_katalog_teks) {
    // ==== QUERY UNTUK KATALOG BUKU TEKS ====
    $sql = "SELECT id, judul_buku, edisi, pengarang, qr_code, jumlah, posisi
            FROM katalog_buku_teks 
            WHERE 1=1";

    if (!empty($keyword)) {
        $sql .= " AND (
                    judul_buku LIKE '%$keyword%' OR
                    edisi LIKE '%$keyword%' OR
                    pengarang LIKE '%$keyword%' OR
                    qr_code LIKE '%$keyword%' OR
                    posisi LIKE '%$keyword%'
                  )";
    }
    $sql .= " ORDER BY id ASC LIMIT 20";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$row['judul_buku']}</td>";
            echo "<td>{$row['edisi']}</td>";
            echo "<td>{$row['pengarang']}</td>";
            echo "<td>{$row['qr_code']}</td>";
            echo "<td>{$row['jumlah']}</td>";
            echo "<td>{$row['posisi']}</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6' class='text-center'>Tidak ada data katalog buku teks.</td></tr>";
    }

} else {
    // ==== QUERY UNTUK BUKU BIASA ====
    $sql = "SELECT 
                MIN(id) AS id,
                no_induk,
                nim,
                nama,
                MAX(judul) AS judul,
                GROUP_CONCAT(pembimbing SEPARATOR ', ') AS pembimbing,
                MAX(tahun) AS tahun,
                kategori_id
            FROM buku
            WHERE (judul IS NOT NULL OR pembimbing IS NOT NULL)";

    if (!empty($kategori_id)) {
        $sql .= " AND kategori_id = '$kategori_id'";
    }
    if (!empty($keyword)) {
        $sql .= " AND (
                    no_induk LIKE '%$keyword%' OR
                    nim LIKE '%$keyword%' OR
                    nama LIKE '%$keyword%' OR
                    judul LIKE '%$keyword%' OR
                    pembimbing LIKE '%$keyword%' OR
                    tahun LIKE '%$keyword%'
                  )";
    }

    $sql .= " GROUP BY no_induk, nim, nama, kategori_id
              ORDER BY id ASC
              LIMIT 20";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$row['no_induk']}</td>";
            echo "<td>{$row['nim']}</td>";
            echo "<td>{$row['nama']}</td>";
            echo "<td>{$row['judul']}</td>";
            echo "<td>{$row['pembimbing']}</td>";
            echo "<td>{$row['tahun']}</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6' class='text-center'>Tidak ada data.</td></tr>";
    }
}
?>
