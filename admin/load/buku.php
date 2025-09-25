<?php include("../koneksi.php"); ?>

<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
    th,
    td {
        vertical-align: middle;
        padding: 6px;
        /* kecilkan padding */
        font-size: 14px;
        /* font lebih kecil */
    }

    th:nth-child(1) {
        width: 100px;
    }

    /* No Induk */
    th:nth-child(2) {
        width: 80px;
    }

    /* NIM */
    th:nth-child(3) {
        width: 150px;
    }

    /* Nama */
    th:nth-child(4) {
        width: 300px;
    }

    /* Judul */
    th:nth-child(5) {
        width: 200px;
    }

    /* Pembimbing */
    th:nth-child(6) {
        width: 70px;
    }

    /* Tahun */
</style>


<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Manajemen Buku</h3>

    </div>
    <!-- Tombol untuk membuka modal -->
    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahBukuModal">
        Tambah Buku
    </button>

    <!-- Modal -->
    <div class="modal fade" id="tambahBukuModal" tabindex="-1" aria-labelledby="tambahBukuLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <!-- Header -->
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahBukuLabel">Tambah Data Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Form -->
                <form action="load/proses/tambah.php" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="kategori_id" class="form-label">Kategori</label>
                            <select id="kategori" name="id_kategori" class="form-select" required onchange="toggleForm(this)">
                                <option value="">Pilih Kategori</option>
                                <?php
                                $kategori = $conn->query("SELECT id, nama_kategori FROM kategori");
                                while ($row = $kategori->fetch_assoc()) {
                                    echo '<option value="' . $row['id'] . '">' . $row['nama_kategori'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <!-- 📌 Form untuk Skripsi -->
                        <div id="form-skripsi" style="display:none;">
                            <div class="mb-2">
                                <label for="no_induk" class="form-label">No. Induk</label>
                                <input type="text" class="form-control" id="no_induk" name="no_induk">
                            </div>

                            <div class="mb-2">
                                <label for="nim" class="form-label">NIM</label>
                                <input type="text" class="form-control" id="nim" name="nim">
                            </div>

                            <div class="mb-2">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nama" name="nama">
                            </div>

                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul</label>
                                <textarea class="form-control" id="judul" name="judul" rows="2"></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="pembimbing" class="form-label">Pembimbing</label>
                                <input type="text" class="form-control" id="pembimbing" name="pembimbing">
                                <small class="text-muted">Pisahkan dengan koma jika lebih dari satu pembimbing.</small>
                            </div>

                            <div class="mb-3">
                                <label for="tahun" class="form-label">Tahun</label>
                                <input type="number" class="form-control" id="tahun" name="tahun" min="1900" max="2100">
                            </div>
                        </div>

                        <!-- 📌 Form untuk Buku Teks -->
                        <div id="form-buku-teks" style="display:none;">
                            <div class="mb-3">
                                <label for="judul_buku" class="form-label">Judul Buku</label>
                                <input type="text" class="form-control" id="judul_buku" name="judul_buku">
                            </div>

                            <div class="mb-3">
                                <label for="edisi" class="form-label">Edisi</label>
                                <input type="text" class="form-control" id="edisi" name="edisi">
                            </div>

                            <div class="mb-3">
                                <label for="pengarang" class="form-label">Pengarang</label>
                                <input type="text" class="form-control" id="pengarang" name="pengarang">
                            </div>

                            <div class="mb-3">
                                <label for="qr_code" class="form-label">QR Code</label>
                                <input type="text" class="form-control" id="qr_code" name="qr_code">
                            </div>

                            <div class="mb-3">
                                <label for="jumlah" class="form-label">Jumlah</label>
                                <input type="number" class="form-control" id="jumlah" name="jumlah" min="1">
                            </div>

                            <div class="mb-3">
                                <label for="posisi" class="form-label">Posisi</label>
                                <input type="text" class="form-control" id="posisi" name="posisi">
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>


            </div>
        </div>
    </div>

    <!-- Modal Edit Buku -->
    <div class="modal fade" id="editBukuModal" tabindex="-1" aria-labelledby="editBukuLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <!-- Header -->
                <div class="modal-header">
                    <h5 class="modal-title" id="editBukuLabel">Edit Data Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Form -->
                <form action="load/proses/proses_edit.php" method="POST">
                    <div class="modal-body">
                        <!-- hidden ID -->
                        <input type="hidden" id="edit_id" name="id">

                        <div class="mb-3">
                            <label for="edit_kategori" class="form-label">Kategori</label>
                            <select id="edit_kategori" name="id_kategori" class="form-select" required onchange="toggleForm(this)">
                                <option value="">Pilih Kategori</option>
                                <?php
                                $kategori = $conn->query("SELECT id, nama_kategori FROM kategori");
                                while ($row = $kategori->fetch_assoc()) {
                                    echo '<option value="' . $row['id'] . '">' . $row['nama_kategori'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Form skripsi -->
                        <div id="edit-form-skripsi" style="display:none;">
                            <div class="mb-2">
                                <label for="edit_no_induk" class="form-label">No. Induk</label>
                                <input type="text" class="form-control" id="edit_no_induk" name="no_induk">
                            </div>
                            <div class="mb-2">
                                <label for="edit_nim" class="form-label">NIM</label>
                                <input type="text" class="form-control" id="edit_nim" name="nim">
                            </div>
                            <div class="mb-2">
                                <label for="edit_nama" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="edit_nama" name="nama">
                            </div>
                            <div class="mb-3">
                                <label for="edit_judul" class="form-label">Judul</label>
                                <textarea class="form-control" id="edit_judul" name="judul" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="edit_pembimbing" class="form-label">Pembimbing</label>
                                <input type="text" class="form-control" id="edit_pembimbing" name="pembimbing">
                            </div>
                            <div class="mb-3">
                                <label for="edit_tahun" class="form-label">Tahun</label>
                                <input type="number" class="form-control" id="edit_tahun" name="tahun" min="1900" max="2100">
                            </div>
                        </div>

                        <!-- Form buku teks -->
                        <div id="edit-form-buku-teks" style="display:none;">
                            <div class="mb-3">
                                <label for="edit_judul_buku" class="form-label">Judul Buku</label>
                                <input type="text" class="form-control" id="edit_judul_buku" name="judul_buku">
                            </div>
                            <div class="mb-3">
                                <label for="edit_edisi" class="form-label">Edisi</label>
                                <input type="text" class="form-control" id="edit_edisi" name="edisi">
                            </div>
                            <div class="mb-3">
                                <label for="edit_pengarang" class="form-label">Pengarang</label>
                                <input type="text" class="form-control" id="edit_pengarang" name="pengarang">
                            </div>
                            <div class="mb-3">
                                <label for="edit_qr_code" class="form-label">QR Code</label>
                                <input type="text" class="form-control" id="edit_qr_code" name="qr_code">
                            </div>
                            <div class="mb-3">
                                <label for="edit_jumlah" class="form-label">Jumlah</label>
                                <input type="number" class="form-control" id="edit_jumlah" name="jumlah" min="1">
                            </div>
                            <div class="mb-3">
                                <label for="edit_posisi" class="form-label">Posisi</label>
                                <input type="text" class="form-control" id="edit_posisi" name="posisi">
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Tombol untuk membuka modal -->
    <button type="button" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#importExcelModal">
        Import Excel
    </button>

    <!-- Modal Import Excel -->
    <div class="modal fade" id="importExcelModal" tabindex="-1" aria-labelledby="importExcelLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Header -->
                <div class="modal-header">
                    <h5 class="modal-title" id="importExcelLabel">Import Data Buku dari Excel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- iframe tersembunyi -->
                <iframe name="hiddenFrame" style="display:none;" id="hiddenFrame"></iframe>

                <!-- Form -->
                <form action="load/proses/import_excel.php" method="POST" enctype="multipart/form-data" target="hiddenFrame">
                    <div class="modal-body">

                        <div class="mb-3">
                            <label for="file_excel" class="form-label">Pilih File Excel (.xlsx / .xls)</label>
                            <input type="file" class="form-control" id="file_excel" name="file_excel" accept=".xls,.xlsx" required>
                        </div>

                        <div class="mb-3">
                            <label for="kategori_id" class="form-label">Kategori</label>
                            <select id="kategoriExcel" name="id_kategori" class="form-select">
                                <option value="">Pilih Kategori</option>
                                <?php
                                $kategori = $conn->query("SELECT id, nama_kategori FROM kategori");
                                while ($row = $kategori->fetch_assoc()) {
                                    echo '<option value="' . $row['id'] . '">' . $row['nama_kategori'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                    </div>

                    <!-- Footer -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>


            </div>
        </div>
    </div>
    <!-- Filter Kategori + Live Search -->
    <div class="row mt-3">
        <div class="col-md-3">
            <select id="filterKategori" class="form-select">
                <option value="">Semua Kategori</option>
                <?php
                $kategori = $conn->query("SELECT id, nama_kategori FROM kategori");
                while ($row = $kategori->fetch_assoc()) {
                    echo '<option value="' . $row['id'] . '">' . $row['nama_kategori'] . '</option>';
                }
                ?>
            </select>
        </div>
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="fa fa-search"></i>
                </span>
                <input type="text" id="searchBuku" class="form-control" placeholder="Penelusuran...">
            </div>
        </div>
    </div>

    <!-- Tabel Buku -->
    <div class="table-responsive mt-4">
        <table class="table table-bordered text-center">
            <thead class="table-light">
                <tr>
                    <th>No Induk</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Judul</th>
                    <th>Pembimbing</th>
                    <th>Tahun</th>
                </tr>
            </thead>
            <tbody id="tabelBuku">
                <!-- Tampil dari proses load/filter -->
            </tbody>
        </table>
    </div>
</div>

<script>
    $(function() {
        // Tambah Buku
        $('#formTambahBuku').on('submit', function(e) {
            e.preventDefault();
            $.post('proses/buku.php', $(this).serialize() + '&aksi=tambah', function(res) {
                Swal.fire('Sukses', 'Buku berhasil ditambahkan', 'success').then(() => location.reload());
            });
        });

        $(document).on('click', '.btn-edit', function() {
            const id = $(this).closest('tr').data('id');

            // ambil data dari atribut row (misal pakai data-*)
            const kategori = $(this).data('kategori');
            const judul = $(this).data('judul');
            const edisi = $(this).data('edisi');
            const pengarang = $(this).data('pengarang');
            const qr_code = $(this).data('qr');
            const jumlah = $(this).data('jumlah');
            const posisi = $(this).data('posisi');

            // isi ke form
            $('#edit_id').val(id);
            $('#edit_kategori').val(kategori);
            $('#edit_judul_buku').val(judul);
            $('#edit_edisi').val(edisi);
            $('#edit_pengarang').val(pengarang);
            $('#edit_qr_code').val(qr_code);
            $('#edit_jumlah').val(jumlah);
            $('#edit_posisi').val(posisi);

            // tampilkan modal
            $('#editBukuModal').modal('show');
        });

       // Hapus Buku
$(document).on('click', '.btn-hapus', function() {
    const row = $(this).closest('tr');
    const id = row.data('id');

    Swal.fire({
        title: 'Yakin ingin hapus?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Hapus'
    }).then(result => {
        if (result.isConfirmed) {
            $.post('proses/hapus_buku.php', { id: id }, function(response) {
                if (response.trim() === 'success') {
                    Swal.fire('Dihapus', 'Data buku berhasil dihapus', 'success')
                        .then(() => row.remove());
                } else {
                    Swal.fire('Gagal', 'Data gagal dihapus: ' + response, 'error');
                }
            });
        }
    });
});


        // Load Data Buku (dengan filter kategori & search)
        function loadBuku(kategori_id = '', search = '') {
            $.get('load/load/filter_buku.php', {
                kategori_id,
                search
            }, function(data) {
                // cek apakah kategori yg dipilih "KATALOG BUKU TEKS"
                const selectedText = $("#filterKategori option:selected").text().trim().toUpperCase();

                if (selectedText === "KATALOG-BUKU-TEKS") {
                    $("#tabelBuku").html(data);
                    $("thead").html(`
        <tr>
            <th>Judul Buku</th>
            <th>Edisi</th>
            <th>Pengarang</th>
            <th>QR Code</th>
            <th>Jumlah</th>
            <th>Posisi</th>
            <th>Aksi</th> <!-- ✅ kolom aksi -->
        </tr>
    `);
                } else {
                    $("#tabelBuku").html(data);
                    $("thead").html(`
        <tr>
            <th>No Induk</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Judul</th>
            <th>Pembimbing</th>
            <th>Tahun</th>
            <th>Aksi</th> <!-- ✅ kolom aksi -->
        </tr>
    `);
                }

            });
        }

        // Load pertama kali
        loadBuku();

        // Filter kategori
        $('#filterKategori').on('change', function() {
            const kategori_id = $(this).val();
            const search = $('#searchBuku').val();
            loadBuku(kategori_id, search);
        });

        // Live Search
        $('#searchBuku').on('keyup', function() {
            const search = $(this).val();
            const kategori_id = $('#filterKategori').val();
            loadBuku(kategori_id, search);
        });
    });
    document.getElementById("hiddenFrame").addEventListener("load", function() {
        // Reload index setelah import selesai
        location.reload();
    });
    function toggleForm(select) {
    let value = select.value; // id kategori
    let formSkripsi = document.getElementById("form-skripsi");
    let formBukuTeks = document.getElementById("form-buku-teks");
    let editSkripsi = document.getElementById("edit-form-skripsi");
    let editBukuTeks = document.getElementById("edit-form-buku-teks");

    if (value === "14") { // kategori Buku Teks
        if (formBukuTeks) formBukuTeks.style.display = "block";
        if (formSkripsi) formSkripsi.style.display = "none";
        if (editBukuTeks) editBukuTeks.style.display = "block";
        if (editSkripsi) editSkripsi.style.display = "none";
    } else {
        if (formBukuTeks) formBukuTeks.style.display = "none";
        if (formSkripsi) formSkripsi.style.display = "block";
        if (editBukuTeks) editBukuTeks.style.display = "none";
        if (editSkripsi) editSkripsi.style.display = "block";
    }
}
$('form[action="load/proses/edit.php"]').on('submit', function(e) {
    e.preventDefault();
    $.post('load/proses/edit.php', $(this).serialize(), function(res) {
        if (res.trim() === "success") {
            Swal.fire("Sukses", "Data berhasil diupdate!", "success")
                .then(() => window.location.href = "index.php?page=buku");
        } else {
            Swal.fire("Gagal", res, "error");
        }
    });
});

</script>