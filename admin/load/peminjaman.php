<h2 class="mt-3 mb-2 fw-semibold" style="color: #0F7A66;">
    <i class="fa-solid fa-list"></i> Sirkulasi Buku
</h2>
<hr class="mb-4">

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div class="d-flex flex-grow-1" style="max-width: 400px;">
        <input type="text" class="form-control me-2 shadow-sm border-0" onkeyup="user()" id="cari"
            placeholder="Cari Peminjam" style="background-color:#FCFCFC;">
        <button class="btn" style="background-color: #00A635; color: white;">
            <i class="fa-solid fa-search"></i>
        </button>
    </div>
    <button class="btn" style="background-color: #F68632; color: white;" onclick="tambah_peminjaman()">
        <i class="fa-solid fa-plus"></i> Tambah Peminjaman
    </button>
</div>

<div id="kontent"></div>

<!-- Modal -->
<div class="modal fade" id="tambah_peminjaman" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-3 shadow-sm border-0">

            <div class="modal-header" style="background-color: #0F7A66;">
                <h5 class="modal-title text-white" id="exampleModalLabel">Tambah Peminjaman</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <form id="form-peminjaman" onsubmit="event.preventDefault(); simpan_pinjaman();">
                <div class="modal-body bg-light-subtle" style="background-color: #FFF8F6;">

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control shadow-sm" id="nama" name="nama"
                            placeholder="Masukkan nama lengkap">
                    </div>

                    <div id="buku-container">
                        <div class="buku-row mb-3 row g-2 align-items-end">
                            <div class="col-md-7">
                                <label class="form-label">Nama Buku</label>
                                <select name="buku_id[]" class="form-select shadow-sm select-buku">
                                    <option value="">Pilih Buku</option>
                                    <?php
                                    include("../koneksi.php");
                                    $buku = $conn->query("SELECT * FROM katalog_buku_teks ORDER BY judul_buku ASC");
                                    while ($b = $buku->fetch_assoc()) {
                                        echo '<option value="' . $b['id'] . '">' . $b['judul_buku'] . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Jumlah</label>
                                <input type="number" name="jumlah[]" class="form-control shadow-sm"
                                    placeholder="Masukkan jumlah buku">
                            </div>
                            <div class="col-md-2 text-end">
                                <button type="button" class="btn btn-outline-danger btn-sm remove-buku">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-sm btn-secondary my-2" onclick="tambahBuku()">
                        <i class="fa-solid fa-plus"></i> Tambah Buku
                    </button>
                </div>

                <div class="modal-footer" style="background-color: #FCFCFC;">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        initSelect2();
    });

    // inisialisasi select2 untuk semua .select-buku
    function initSelect2() {
        $('.select-buku').select2({
            dropdownParent: $('#tambah_peminjaman'),
            placeholder: "Cari judul buku...",
            allowClear: true,
            width: '100%'
        });
    }

    function tambahBuku() {
        const bukuContainer = document.getElementById('buku-container');
        const firstRow = document.querySelector('.buku-row');
        const newRow = firstRow.cloneNode(true);

        // reset nilai
        newRow.querySelector('select').value = "";
        newRow.querySelector('input').value = "";

        // hapus select2 lama
        $(newRow).find('select').next('.select2').remove();
        $(newRow).find('select').removeAttr('data-select2-id tabindex aria-hidden');

        // tambahkan row baru
        bukuContainer.appendChild(newRow);

        // re-init hanya untuk select yang baru
        initSelect2();
    }

    // event delegasi hapus baris
    document.getElementById('buku-container').addEventListener('click', function(e) {
        if (e.target.closest('.remove-buku')) {
            const rows = document.querySelectorAll('.buku-row');
            if (rows.length > 1) {
                e.target.closest('.buku-row').remove();
            } else {
                alert("Minimal satu buku harus ada.");
            }
        }
    });


    function simpan_pinjaman() {
        const form = document.getElementById('form-peminjaman');
        const formData = new FormData(form);

        if (!formData.get('nama')) {
            alert("Nama harus diisi.");
            return;
        }

        // Cek minimal satu buku dipilih
        const bukuDipilih = formData.getAll('buku_id[]').some(val => val !== "");
        if (!bukuDipilih) {
            alert("Minimal pilih satu buku.");
            return;
        }

        const xhr = new XMLHttpRequest();
        xhr.open("POST", "proses/simpan_pinjaman.php", true);

        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    alert(xhr.responseText); // Hanya muncul jika semua insert berhasil
                    location.reload();
                } else {
                    alert("Gagal menyimpan: " + xhr.responseText);
                }
            }
        };

        xhr.send(formData);
    }
</script>