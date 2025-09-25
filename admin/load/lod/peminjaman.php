<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header fw-semibold" style="background-color: #0F7A66; color: white;">
            <i class="fa-solid fa-book"></i> Daftar Peminjaman & Pengembalian Buku
        </div>
        <div class="table-responsive">
            <table class="table table-bordered shadow-sm rounded">
                <thead class="text-center" style="background-color: #0F7A66; color: white;">
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th>Nama Peminjam</th>
                        <th>Buku</th>
                        <th>Jumlah</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th style="width: 10%;">Aksi</th>
                    </tr>
                </thead>
                <tbody class="align-middle text-center" style="background-color: #FCFCFC;">
                    <?php
                    include("../../../koneksi.php");

                    $cari = isset($_POST['cari']) ? $_POST['cari'] : '';

                    $stmt = $conn->prepare("
                        SELECT 
                            d.id AS id_detail,
                            p.id AS id_peminjaman,
                            d.jumlah,
                            p.nama,
                            b.judul_buku,
                            p.tanggal_pinjam,
                            d.tanggal_kembali,
                            d.status
                        FROM peminjaman p
                        LEFT JOIN peminjaman_detail d ON p.id = d.id_peminjaman
                        LEFT JOIN katalog_buku_teks b ON d.id_buku = b.id
                        WHERE p.nama LIKE CONCAT('%', ?, '%')
                        ORDER BY p.id DESC
                    ");
                    $stmt->bind_param("s", $cari);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows < 1) {
                        echo '<tr><td class="text-danger text-center" colspan="8">Data tidak ditemukan</td></tr>';
                    } else {
                        $no = 1;
                        while ($row = $result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>' . $no++ . '</td>';
                            echo '<td>' . htmlspecialchars($row['nama']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['judul_buku'] ?? '-') . '</td>';
                            echo '<td>' . htmlspecialchars($row['jumlah'] ?? '-') . '</td>';
                            echo '<td>' . htmlspecialchars($row['tanggal_pinjam']) . '</td>';
                            echo '<td>' . ($row['tanggal_kembali'] ?? '-') . '</td>';
                            echo '<td>' . ($row['status'] ?? 'dipinjam') . '</td>';
                            echo '<td>';

                            // pastikan id_detail tidak null
                            if (!empty($row['id_detail'])) {
                                $id_detail = (int)$row['id_detail'];

                                if ($row['status'] === "dipinjam") {
                                    // tombol kembalikan
                                    echo '<button class="btn btn-sm btn-success" title="Kembalikan" onclick="bukaModalPengembalian(' . $id_detail . ')">';
                                    echo '<i class="fa-solid fa-rotate-left"></i>';
                                    echo '</button>';
                                } elseif ($row['status'] === 'dikembalikan') {
                                    // tombol hapus
                                    echo '<button class="btn btn-sm btn-danger" title="Hapus" onclick="hapusDetail(' . $id_detail . ')">';
                                    echo '<i class="fa-solid fa-trash"></i>';
                                    echo '</button>';
                                } else {
                                    // kalau status selain null/dikembalikan
                                    echo '-';
                                }
                            } else {
                                // kalau id_detail kosong (belum ada detail)
                                echo '-';
                            }


                            echo '</td>';
                            echo '</tr>';
                        }
                    }
                    $stmt->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Pengembalian -->
<div class="modal fade" id="modalPengembalian" tabindex="-1" aria-labelledby="modalPengembalianLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header" style="background-color: #0F7A66; color: white;">
                <h5 class="modal-title" id="modalPengembalianLabel">Konfirmasi Pengembalian</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="id_detail_kembali">
                <p>Apakah Anda yakin ingin mengembalikan buku ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" onclick="prosesPengembalian()">Kembalikan</button>
            </div>
        </div>
    </div>
</div>

<script>
    function bukaModalPengembalian(id_detail) {
        document.getElementById('id_detail_kembali').value = id_detail;
        const modal = new bootstrap.Modal(document.getElementById('modalPengembalian'));
        modal.show();
    }

    function prosesPengembalian() {
        const id_detail = document.getElementById('id_detail_kembali').value;

        fetch('proses/proses_kembalikan.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `id_detail=${encodeURIComponent(id_detail)}`
            })
            .then(res => res.text())
            .then(res => {
                alert(res);
                location.reload();
            })
            .catch(err => {
                alert('Gagal memproses pengembalian');
                console.error(err);
            });
    }

    function hapusDetail(id_detail) {
        if (confirm("Yakin ingin menghapus data pengembalian ini?")) {
            fetch('proses/hapus_detail.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `id_detail=${encodeURIComponent(id_detail)}`
                })
                .then(res => res.text())
                .then(res => {
                    alert(res);
                    location.reload();
                })
                .catch(err => {
                    alert('Gagal menghapus');
                    console.error(err);
                });
        }
    }
</script>