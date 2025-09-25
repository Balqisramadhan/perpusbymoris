<?php
include("../../koneksi.php");


$id = intval($_POST['id'] ?? 0);
// echo $id;
if (!$id) {
    http_response_code(400);
    echo "ID tidak valid.";
    exit;
}

$conn->begin_transaction();

$conn->query("DELETE FROM peminjaman_detail WHERE id_peminjaman = $id");
$conn->query("DELETE FROM peminjaman WHERE id = $id");

if ($conn->commit()) {
    echo "Berhasil dihapus.";
} else {
    $conn->rollback();
    http_response_code(500);
    echo "Gagal menghapus data.";
}
?>
