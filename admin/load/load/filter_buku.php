<?php
include("../../../koneksi.php");

$kategori_id = isset($_GET['kategori_id']) ? $conn->real_escape_string($_GET['kategori_id']) : '';
$keyword     = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// === Pagination setting ===
$limit  = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;   // default 10 data per halaman
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;      // halaman aktif
$offset = ($page - 1) * $limit;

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
    $sql = "SELECT id, judul_buku, edisi, pengarang, qr_code, jumlah, posisi, '$kategori_id' AS kategori_id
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

    $sql .= " ORDER BY id ASC LIMIT $limit OFFSET $offset";

    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "
        <tr data-id='" . htmlspecialchars($row['id']) . "'>
            <td>" . htmlspecialchars($row['judul_buku']) . "</td>
            <td>" . htmlspecialchars($row['edisi']) . "</td>
            <td>" . htmlspecialchars($row['pengarang']) . "</td>
            <td>" . htmlspecialchars($row['qr_code']) . "</td>
            <td>" . htmlspecialchars($row['jumlah']) . "</td>
            <td>" . htmlspecialchars($row['posisi']) . "</td>
            <td class='aksi-col'>
                <button class='btn btn-sm btn-warning btn-edit'
                    data-id='" . htmlspecialchars($row['id']) . "'
                    data-kategori='" . htmlspecialchars($row['kategori_id']) . "'
                    data-judul='" . htmlspecialchars($row['judul_buku']) . "'
                    data-edisi='" . htmlspecialchars($row['edisi']) . "'
                    data-pengarang='" . htmlspecialchars($row['pengarang']) . "'
                    data-qr='" . htmlspecialchars($row['qr_code']) . "'
                    data-jumlah='" . htmlspecialchars($row['jumlah']) . "'
                    data-posisi='" . htmlspecialchars($row['posisi']) . "'>
                    <i class='fa fa-edit'></i>
                </button>
                <button class='btn btn-sm btn-danger btn-hapus' 
                    data-id='" . htmlspecialchars($row['id']) . "' 
                    data-kategori='" . htmlspecialchars($row['kategori_id']) . "'>
                    <i class='fa fa-trash'></i>
                </button>
            </td>
        </tr>";
        }
    } else {
        echo "<tr><td colspan='7' class='text-center'>Tidak ada data katalog buku teks.</td></tr>";
    }
} else {
    // ==== QUERY UNTUK BUKU BIASA (skripsi) ====
    $sql = "SELECT 
                MIN(id) AS id,
                no_induk,
                nim,
                nama,
                MAX(judul) AS judul,
                GROUP_CONCAT(DISTINCT pembimbing SEPARATOR ', ') AS pembimbing,
                MAX(tahun) AS tahun,
                kategori_id
            FROM buku
            WHERE (judul IS NOT NULL OR pembimbing IS NOT NULL)";

    // filter kategori
    if (!empty($kategori_id)) {
        $sql .= " AND kategori_id = '$kategori_id'";
    }

    // filter keyword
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

    // group, order, limit + pagination
    $sql .= " GROUP BY no_induk, nim, nama, kategori_id
              ORDER BY id ASC
              LIMIT $limit OFFSET $offset";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "
    <tr data-id='" . htmlspecialchars($row['id']) . "'>
        <td>" . htmlspecialchars($row['no_induk']) . "</td>
        <td>" . htmlspecialchars($row['nim']) . "</td>
        <td>" . htmlspecialchars($row['nama']) . "</td>
        <td>" . htmlspecialchars($row['judul']) . "</td>
        <td>" . htmlspecialchars($row['pembimbing']) . "</td>
        <td>" . htmlspecialchars($row['tahun']) . "</td>
        <td>
            <button class='btn btn-sm btn-warning btn-edit'
                data-id='" . htmlspecialchars($row['id']) . "'
                data-kategori='" . htmlspecialchars($row['kategori_id']) . "'
                data-noinduk='" . htmlspecialchars($row['no_induk']) . "'
                data-nim='" . htmlspecialchars($row['nim']) . "'
                data-nama='" . htmlspecialchars($row['nama']) . "'
                data-judul='" . htmlspecialchars($row['judul']) . "'
                data-pembimbing='" . htmlspecialchars($row['pembimbing']) . "'
                data-tahun='" . htmlspecialchars($row['tahun']) . "'>
                <i class='fa fa-edit'></i>
            </button>
            <button class='btn btn-sm btn-danger btn-hapus' 
                data-id='" . htmlspecialchars($row['id']) . "' 
                data-kategori='" . htmlspecialchars($row['kategori_id']) . "'>
                <i class='fa fa-trash'></i>
            </button>
        </td>
    </tr>";
        }
    } else {
        echo "<tr><td colspan='7' class='text-center'>Tidak ada data.</td></tr>";
    }
}
?>
