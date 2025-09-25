<?php
include("../../koneksi.php");

$id_detail = intval($_POST['id_detail'] ?? 0);
if (!$id_detail) {
    http_response_code(400);
    echo "ID Detail tidak valid.";
    exit;
}

$query = "UPDATE peminjaman_detail 
          SET status = 'dikembalikan', tanggal_kembali = NOW() 
          WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_detail);

if ($stmt->execute()) {
    echo "Pengembalian berhasil diproses.";
} else {
    http_response_code(500);
    echo "Gagal memproses pengembalian: " . $conn->error;
}

