<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
if ($_SESSION['tipe'] !== 'Admin') {
    header("Location: ../login.php");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>STEI Admin</title>
    <link rel="shortcut icon" href="../assets/logo/STEI_logo.png" type="image/x-icon">
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/font/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            background-color: #f4f6f9;
        }

        #page-wrapper {
            flex: 1;
            display: flex;
            flex-direction: row;
        }

        #main_content {
            flex: 1;
            padding-bottom: 30px;
            margin-left: 250px;
            transition: margin-left 0.3s ease;
        }

        body.sidebar-collapsed #main_content {
            margin-left: 60px;
        }

        .sidebar {
            width: 250px;
            background-color: white;
            color: black;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            transition: all 0.3s ease;
            overflow-y: auto;
        }

        .sidebar.collapsed {
            width: 60px;
        }

        .sidebar .nav-link {
            color: blue;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            white-space: nowrap;
        }

        .sidebar .nav-link span {
            display: inline;
        }

        .sidebar.collapsed .nav-link span,
        .sidebar.collapsed h6,
        .sidebar.collapsed .logo-wrapper {
            display: none !important;
        }

        .sidebar .nav-link.active {
            background-color: #00b0f0;
            border-radius: 10px;
            margin: 5px;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
        }

        .logo-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .sidebar img {
            width: 130px;
            margin-top: 20px;
        }

        .btn-keluar {
            position: relative;
            bottom: 12px;
            left: 12px;
            background-color: red;
            color: white;
            text-align: center;
            padding: 6px 0;
            border: none;
            border-radius: 5px;
            margin-top: 20px;
            width: calc(100% - 24px);
        }

        .sidebar h6 {
            text-align: center;
            font-size: 18px;
            margin-top: 5px;
        }

        #sidebarToggle {
            position: fixed;
            top: 15px;
            left: 15px;
            background: #00A635;
            border: none;
            color: blue;
            padding: 6px 10px;
            z-index: 1050;
            border-radius: 4px;
            display: none;
        }

        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            #main_content {
                margin-left: 50px !important;
            }

            #sidebarToggle {
                display: flex;
            }

            footer {
                margin-left: 0 !important;
            }
        }

        #overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1035;
            display: none;
        }

        @keyframes jump {

            0%,
            100% {
                transform: translateY(0);
            }

            30% {
                transform: translateY(-18px);
            }
        }

        #jumping-text .jump {
            display: inline-block;
            animation: jump 1.2s infinite;
        }

        footer {
            background-color: #0F7A66;
            color: white;
            text-align: center;
            padding: 12px 0;
        }
    </style>

    <!-- PHP untuk animasi delay -->
    <?php for ($i = 1; $i <= 18; $i++): ?>
        <style>
            #jumping-text .jump:nth-child(<?= $i ?>) {
                animation-delay: <?= ($i - 1) * 0.08 ?>s;
            }
        </style>
    <?php endfor; ?>

</head>

<body>
    <button id="sidebarToggle"><i class="fas fa-bars"></i></button>

    <div id="overlay"></div>

    <!-- <div id="loading-overlay"
        style="display:none; position:fixed;z-index:9999;top:0;left:0;width:100vw;height:100vh;background:rgba(0,166,53,0.85);display:flex;flex-direction:column;align-items:center;justify-content:center;">
        <img src="../assets/logo/STEI_logo.png" alt="" width="110" class="mb-3">
        <div id="jumping-text"
            style="font-size:38px;font-weight:bold;color:white;letter-spacing:2px;display:flex;gap:2px;">
            <span class="jump">T</span><span class="jump">u</span><span class="jump">n</span><span
                class="jump">g</span><span class="jump">g</span><span class="jump">u</span>
            <span style="width:10px;"></span>
            <span class="jump">S</span><span class="jump">e</span><span class="jump">b</span><span
                class="jump">e</span><span class="jump">n</span><span class="jump">t</span><span
                class="jump">a</span><span class="jump">r</span><span class="jump">.</span><span class="jump">.</span>
        </div>
    </div> -->

    <div id="page-wrapper">
        <div class="sidebar shadow" id="sidebar">
            <div class="sidebar-wrapper">
                <div class="logo-wrapper mb-4">
                    <img src="../assets/logo/STEI_logo.png" alt="Logo Universitas" class="img-fluid" />
                </div>
                <h6>PERPUSTAKAAN STEI ITB</h6>
                <ul class="nav flex-column mt-3" id="sidebar-menu">
                    <a href="index.php?page=user"
                        class="nav-link text-dark <?php if (isset($_GET['page']) && $_GET['page'] == 'user') echo 'active'; ?>">
                        <i class="fa-solid fa-users me-3"></i><span>Users</span>
                    </a>

                    <a href="index.php?page=buku"
                        class="nav-link text-dark <?php if (isset($_GET['page']) && $_GET['page'] == 'buku') echo 'active'; ?>">
                        <i class="fa-solid fa-building-user me-3"></i><span>Buku</span>
                    </a>
                    <a href="index.php?page=peminjaman"
                        class="nav-link text-dark <?php if (isset($_GET['page']) && $_GET['page'] == 'peminjaman') echo 'active'; ?>">
                        <i class="fa-solid fa-list me-3"></i><span>SIRKULASI</span>
                    </a>

                </ul>
                <a href="../logout.php" class="btn btn-keluar position-absolute bottom-0 mb-2">
                    <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Keluar
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div id="main_content" class="container mt-2" style="margin-left:250px;">
            <?php include("load/" . $_GET['page'] . ".php"); ?>
        </div>
    </div>
    <div id="aksi" class="d-none"></div>
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/font/js/all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('overlay');

        sidebarToggle.addEventListener('click', () => {
            if (window.innerWidth <= 1024) {
                sidebar.classList.toggle('show');
                overlay.style.display = sidebar.classList.contains('show') ? 'block' : 'none';
            } else {
                sidebar.classList.toggle('collapsed');
                document.body.classList.toggle('sidebar-collapsed');
            }
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.style.display = 'none';
        });


        window.onload = () => {

            user();

            prodi();
            pinjaman();
            hideLoading();

        }

        function pinjaman() {
            $("#kontent").load("load/lod/peminjaman.php");
        }

        function tambah_peminjaman() {
            $("#tambah_peminjaman").modal("show");
        }


        function user() {
            var cari = {
                cari: $("#cari").val()
            }
            $("#kontent1").load("load/lod/user.php", cari)
        }



        function prodi() {
            var cair = {
                cari: $("#cari1").val()
            }
            $("#konten_prodi").load("load/lod/prodi.php", cair)
            // alert("halo")
        }

        function hapus(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger"
                },
                buttonsStyling: false
            });

            swalWithBootstrapButtons.fire({
                title: "Apakah kamu yakin?",
                text: "Data ini akan dihapus secara permanen!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, tetap hapus!",
                cancelButtonText: "Tidak, batal!",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Kirim permintaan hapus ke PHP via AJAX
                    showLoading()
                    $.post("proses/hapus_user.php", {
                        id: id
                    }, function(res) {
                        if (res === "success") {
                            hideLoading()
                            swalWithBootstrapButtons.fire(
                                "Terhapus!",
                                "Akun telah terhapus!",
                                "success"
                            ).then(() => {
                                user(); // Refresh tabel
                            });
                        } else {
                            hideLoading()
                            swalWithBootstrapButtons.fire(
                                "Gagal!",
                                res,
                                "error"
                            );
                        }
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    swalWithBootstrapButtons.fire(
                        "Dibatalkan",
                        "Akun masih aman kok :)",
                        "error"
                    );
                }
            });
        }

        function edit(id, username, nama, level) {
            $("#tambah_user").modal("show");
            $("#save").addClass("d-none");
            $("#edit").removeClass("d-none");

            // Isi form dengan data lama
            $("#nama").val(nama);
            $("#level").val(level); // ✅ ini yang benar
            $("#username").val(username);
            $("#password").val("");

            // Simpan ID user yang diedit ke hidden input (kalau perlu)
            $("#user_id").val(id); // pastikan kamu punya input hidden dengan id="user_id"

        }

        function simpan_perubahan() {
            var data = {
                nama: $("#nama").val(),
                level: $("#level").val(),
                username: $("#username").val(),
                password: $("#password").val(),
                id: $("#user_id").val()
            }
            let nama = $("#nama").val();
            let level = $("#level").val();
            let username = $("#username").val();
            let password = $("#password").val();
            if (!nama || !level || !username || !password) {
                Swal.fire({
                    title: "Gagal!",
                    text: "Pastikan semua data terisi",
                    icon: "error"
                }).then(() => data())
            } else {
                showLoading()
                $("#aksi").load("proses/edit_user.php", data, function(hasil) {
                    // alert(hasil);
                    if (hasil == "success") {
                        hideLoading()
                        Swal.fire({
                            title: "Sukses!",
                            text: "Data berhasil disimpan",
                            icon: "success"
                        });
                        user()
                        $("#tambah_user").modal("hide")
                    } else {
                        hideLoading();
                        Swal.fire({
                            title: "Gagal!",
                            text: "Data gagal disimpan",
                            icon: "error"
                        });
                    }
                })
            }
        }

        function tambah_user() {
            $("#tambah_user").modal("show");
            $("#edit").addClass("d-none");
            $("#save").removeClass("d-none");
            $("#nama").val("");
            $("#level").val("");
            $("#username").val("");
            $("#password").val("");
        }



        function data() {
            $("#nama").val("");
            $("#level").val("");
            $("#username").val("");
            $("#password").val("");
        }

        function kosong() {
            $("#nama").val("");
            $("#kepala").val("");
            $("#akreditasi").val("");
            $("#nomor").val("");

        }

        function kosong1() {
            $("#nama").val("");
            $("#fakultas").val("");
            $("#nipt").val("");
            $("#jenis").val("");
            $("#gelar").val("");
            $("#keterangan").val("");
            $("#akreditasi").val("");
            $("#nomor").val("");


        }

        function simpan() {
            var data = {
                nama: $("#nama").val(),

                level: $("#level").val(),
                username: $("#username").val(),
                password: $("#password").val()
            }
            let nama = $("#nama").val();

            let level = $("#level").val();
            let username = $("#username").val();
            let password = $("#password").val();
            if (!nama || !level || !username || !password) {
                Swal.fire({
                    title: "Gagal!",
                    text: "Pastikan semua data terisi",
                    icon: "error"
                }).then(() => data())
            } else {

                $("#aksi").load("proses/tambah_user.php", data, function(hasil) {
                    // alert(hasil);
                    showLoading()
                    if (hasil == "berhasil") {
                        hideLoading()
                        Swal.fire({
                            title: "Sukses!",
                            text: "Data berhasil disimpan",
                            icon: "success"
                        });
                        user()
                        $("#tambah_user").modal("hide")
                    } else {
                        hideLoading()
                        Swal.fire({
                            title: "Gagal!",
                            text: "Data gagal disimpan",
                            icon: "error"
                        });
                    }
                })
            }
        }

        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }

        function show(id) {
            const password = document.getElementById("password-" + id);
            const bintang = document.getElementById("bintang-" + id);
            const icon = document.getElementById("icon-" + id);

            if (icon.classList.contains("fa-eye-slash")) {
                password.classList.remove("d-none");
                bintang.classList.add("d-none");
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                password.classList.add("d-none");
                bintang.classList.remove("d-none");
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        }
    </script>
    <!-- Footer -->

</body>

</html>