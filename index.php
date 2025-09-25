<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
if (!in_array($_SESSION['tipe'], ['Admin', 'Operator'])) {
    header("Location: login.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>STEI</title>
    <link rel="shortcut icon" href="assets/logo/STEI_logo.png" type="image/x-icon">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="assets/font/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* --- Global Layout --- */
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
            display: flex;
            flex: 1;
        }

        #main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            margin-left: 250px;
            transition: margin-left 0.3s ease;
        }

        #main-content {
            flex: 1;
            padding: 20px;
        }

        footer {
            background-color: #0F7A66;
            color: white;
            text-align: center;
            padding: 12px 0;
        }

        /* --- Sidebar --- */
        .sidebar {
            width: 250px;
            background-color: white;
            color: black;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            transition: transform 0.3s ease, width 0.3s ease;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            transform: translateX(0);
        }

        .sidebar-wrapper {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .sidebar .nav-link {
            color: white;
            padding: 10px 20px;
            display: flex;
            align-items: center;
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

        .sidebar h6 {
            text-align: center;
            font-size: 18px;
            margin-top: 5px;
        }

        /* --- Table Style --- */
        .table-wrapper {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 12px;
            overflow-x: auto;
        }

        .table td,
        .table th {
            border: 1px solid #ddd;
            vertical-align: middle;
            background-color: #fff;
            text-align: center;
        }

        .table td:last-child,
        .table th:last-child {
            width: 100px;
        }

        td {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        td .pdf-box span {
            display: inline-block;
            max-width: 160px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        /* --- Toggle Button --- */
        #sidebarToggle {
            position: fixed;
            top: 15px;
            left: 15px;
            background: #00A635;
            border: none;
            color: white;
            padding: 6px 10px;
            z-index: 1050;
            border-radius: 4px;
            display: none;
        }

        /* --- Overlay --- */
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

        /* --- Loading Overlay --- */
        #loading-overlay {
            position: fixed;
            z-index: 9999;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 166, 53, 0.85);
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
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




        #jumping-text .jump {
            display: inline-block;
            animation: jump 1.2s infinite;
        }

        /* --- Responsive Behavior --- */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                width: 250px !important;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            #main-wrapper {
                margin-left: 0 !important;
            }

            .sidebar .nav-link span,
            .sidebar h6,
            .sidebar a {
                font-size: 14px !important;
            }

            .sidebar img {
                width: 40px !important;
                margin-top: 10px;
            }

            .sidebar .nav-link {
                text-align: center;
                padding: 10px 0;
                font-size: 0.9rem;
            }

            .btn-keluar {
                font-size: 0;
            }

            .btn-keluar i {
                font-size: 1.2rem;
            }

            #sidebarToggle {
                display: flex !important;
            }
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
    <!-- Main Area -->
    <div id="main-wrapper" class="py-4" style="margin-left:0; width:100%;">
        <div id="main-content" class="container-fluid px-3">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <?php
                    $page = $_GET['page'] ?? 'dashboard';
                    $allowed_pages = ['dashboard', 'buku'];

                    // Jika halaman tidak valid
                    if (!in_array($page, $allowed_pages)) {
                        $page = 'dashboard';
                    }

                    // Load halaman setelah validasi
                    include("load/$page.php");
                    ?>
                </div>
            </div>
        </div>
    </div>

    </div>

    <div id="aksi" class="d-none"></div>

    <!-- Scripts -->
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/jquery.js"></script>
    <script src="assets/font/js/all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>


        $('#sidebarToggle').on('click', function() {
            $('#sidebar').toggleClass('show');
            $('#overlay').toggle();
        });

        $('#overlay').on('click', function() {
            $('#sidebar').removeClass('show');
            $('#overlay').hide();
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
                showLoading();
                $.post("proses/hapus_ijazah.php", {
                    id: id
                }, function(res) {
                    if (res === "success") {
                        hideLoading()
                        swalWithBootstrapButtons.fire(
                            "Terhapus!",
                            "Akun telah terhapus!",
                            "success"
                        ).then(() => {
                            ijazah(); // Refresh tabel
                        });
                    } else {
                        hideLoading();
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
    