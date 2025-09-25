<?php
include("../../koneksi.php");

$id_detail = intval($_POST['id_detail'] ?? 0);
if (!$id_detail) {
    http_response_code(400);
    echo "ID Detail tidak valid.";
    exit;
}

// Cari id_peminjaman dari detail
$getPeminjaman = $conn->prepare("SELECT id_peminjaman FROM peminjaman_detail WHERE id = ?");
$getPeminjaman->bind_param("i", $id_detail);
$getPeminjaman->execute();
$res = $getPeminjaman->get_result();
if ($res->num_rows < 1) {
    echo "Data detail tidak ditemukan.";
    exit;
}
$id_peminjaman = $res->fetch_assoc()['id_peminjaman'];

// Hapus detail
$deleteDetail = $conn->prepare("DELETE FROM peminjaman_detail WHERE id = ? AND status = 'dikembalikan'");
$deleteDetail->bind_param("i", $id_detail);

if ($deleteDetail->execute()) {
    // Cek apakah masih ada detail lain di peminjaman ini
    $cek = $conn->prepare("SELECT COUNT(*) as jml FROM peminjaman_detail WHERE id_peminjaman = ?");
    $cek->bind_param("i", $id_peminjaman);
    $cek->execute();
    $jml = $cek->get_result()->fetch_assoc()['jml'];

    if ($jml == 0) {
        // kalau sudah tidak ada detail, hapus parent juga
        $hapusParent = $conn->prepare("DELETE FROM peminjaman WHERE id = ?");
        $hapusParent->bind_param("i", $id_peminjaman);
        $hapusParent->execute();
    }

    echo "Data pengembalian berhasil dihapus.";
} else {
    http_response_code(500);
    echo "Gagal menghapus: " . $conn->error;
}
