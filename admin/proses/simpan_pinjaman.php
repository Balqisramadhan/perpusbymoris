<?php
include("../../koneksi.php");

// Debug sementara: simpan POST ke file log
file_put_contents("debug_post.log", print_r($_POST, true));

// Ambil data utama
$nama = $_POST['nama'] ?? '';
$tujuan = 'Peminjaman Buku';
$buku_ids = isset($_POST['buku_id']) ? (array) $_POST['buku_id'] : [];
$jumlahs = isset($_POST['jumlah']) ? (array) $_POST['jumlah'] : [];

// Validasi dasar
if (empty($nama) || empty($tujuan) || empty($buku_ids) || empty($jumlahs)) {
    http_response_code(400);
    echo "Data tidak lengkap.";
    exit;
}

// Pastikan array panjang sama
if (count($buku_ids) !== count($jumlahs)) {
    http_response_code(400);
    echo "Data buku tidak valid.";
    exit;
}

// --- Simpan header peminjaman ---
$stmt = $conn->prepare("INSERT INTO peminjaman (nama, tujuan, tanggal_pinjam) VALUES (?, ?, NOW())");
if (!$stmt) {
    http_response_code(500);
    echo "Prepare gagal peminjaman: " . $conn->error;
    exit;
}
$stmt->bind_param("ss", $nama, $tujuan);
if (!$stmt->execute()) {
    http_response_code(500);
    echo "Gagal simpan peminjaman: " . $stmt->error;
    exit;
}
$id_peminjaman = $conn->insert_id;

// --- Simpan detail ---
$stmt_detail = $conn->prepare("
    INSERT INTO peminjaman_detail (id_peminjaman, id_buku, jumlah, status, tanggal_kembali) 
    VALUES (?, ?, ?, 'dipinjam', NULL)
");
if (!$stmt_detail) {
    http_response_code(500);
    echo "Prepare gagal detail: " . $conn->error;
    exit;
}

$stmt_detail->bind_param("iii", $id_peminjaman, $id_buku, $jml);

// Loop semua buku
for ($i = 0; $i < count($buku_ids); $i++) {
    $id_buku = intval($buku_ids[$i]);
    $jml     = intval($jumlahs[$i]);

    if ($id_buku <= 0 || $jml <= 0) continue;

    if (!$stmt_detail->execute()) {
        http_response_code(500);
        echo "Gagal insert detail ke-$i: " . $stmt_detail->error;
        exit;
    }
}

// Jika semua sukses
http_response_code(200);
echo "Berhasil disimpan.";
?>
