<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$kategori_pemasukan = array();
$kategori_pengeluaran = array();

foreach ($kategori as $item) {
    if ($item->jenis == 'pemasukan') {
        $kategori_pemasukan[] = $item;
    } elseif ($item->jenis == 'pengeluaran') {
        $kategori_pengeluaran[] = $item;
    }
}

// Kategori pengguna di atas, kategori bawaan di bawah.
// Masing-masing kelompok diurutkan berdasarkan abjad.
$urutkan_kategori = function (&$daftar) {
    usort($daftar, function ($a, $b) {
        $a_bawaan = is_null($a->id_user);
        $b_bawaan = is_null($b->id_user);

        if ($a_bawaan != $b_bawaan) {
            return $a_bawaan ? 1 : -1;
        }

        return strcasecmp($a->nama_kategori, $b->nama_kategori);
    });
};

$urutkan_kategori($kategori_pemasukan);
$urutkan_kategori($kategori_pengeluaran);

$nama = $this->session->userdata('nama_lengkap');
$pesan_sukses = $this->session->flashdata('success');
$pesan_error = $this->session->flashdata('error');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - DAUNKU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            background: #123F1B;
        }

        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
            padding: 20px;
        }

        /* SIDEBAR */
        .sidebar {
            width: 245px;
            flex-shrink: 0;
            background: linear-gradient(160deg, #123F1B, #0d3015);
            color: white;
            padding: 30px 0;
            border-radius: 22px 0 0 22px;
            position: relative;
            overflow: hidden;
        }

        .sidebar::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: rgba(255,255,255,0.035);
            bottom: -90px;
            left: -75px;
            pointer-events: none;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 24px;
            margin-bottom: 45px;
            color: white;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .logo img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .menu-title {
            padding: 0 25px;
            margin-bottom: 12px;
        }

        .menu-link {
            display: block;
            padding: 14px 25px;
            margin-left: 18px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 12px 0 0 12px;
            transition: 0.2s;
        }

        .menu-link:hover {
            background: rgba(255,255,255,0.12);
            color: white;
            padding-left: 30px;
        }

        .menu-link.active {
            background: white;
            color: #123F1B;
            font-weight: 600;
            border-radius: 15px 25px 25px 15px;
            position: relative;
            margin-right: -22px;
            padding-right: 35px;
            z-index: 5;
        }

        .logout-link {
            display: block;
            margin: 35px 18px 0;
            padding: 14px 25px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            border-radius: 10px;
            transition: 0.2s;
        }

        .logout-link:hover {
            background: rgba(255,255,255,0.12);
            color: white;
        }

        /* KONTEN UTAMA */
        .main-content {
            flex: 1;
            min-width: 0;
            background: #F8F7EF;
            background-image:
                radial-gradient(circle at 95% 3%, rgba(189,211,167,0.28), transparent 25%),
                radial-gradient(circle at 5% 95%, rgba(144,173,46,0.08), transparent 25%);
            border-radius: 22px;
            padding: 35px;
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #e8e8dc;
            margin-bottom: 30px;
            gap: 12px;
        }

        .topbar-title {
            color: #777;
            font-size: 13px;
        }

        .topbar-user {
            color: #123F1B;
            font-size: 13px;
            font-weight: 600;
            background: rgba(189,211,167,0.25);
            border: 1px solid rgba(144,173,46,0.2);
            padding: 9px 17px;
            border-radius: 30px;
        }

        .page-title {
            color: #123F1B;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .page-description {
            color: #888;
            font-size: 13px;
            margin-bottom: 0;
        }

        /* PENCARIAN */
        .search-category {
            max-width: 400px;
            margin: 25px 0 20px;
        }

        .search-category .form-control {
            font-size: 13px;
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid #e2e8df;
            background: white;
        }

        .search-category .form-control:focus {
            border-color: #90AD2E;
            box-shadow: 0 0 0 0.2rem rgba(144,173,46,0.15);
        }

        /* ACCORDION */
        .accordion-item {
            background: white;
            border: 1px solid #eeeeE5 !important;
            border-radius: 16px !important;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(18,63,27,0.05) !important;
        }

        .accordion-button {
            background: white;
            color: #123F1B;
            font-size: 14px;
            font-weight: 600;
            padding: 19px 22px;
            box-shadow: none !important;
        }

        .accordion-button:not(.collapsed) {
            background: #123F1B;
            color: white;
        }

        .accordion-button:focus {
            box-shadow: none;
            border-color: transparent;
        }

        .accordion-button::after {
            filter: brightness(0) saturate(100%) invert(17%) sepia(22%) saturate(1900%) hue-rotate(82deg) brightness(90%);
        }

        .accordion-button:not(.collapsed)::after {
            filter: brightness(0) invert(1);
        }

        .accordion-body {
            padding: 18px 22px;
        }

        /* DAFTAR KATEGORI */
        .category-list {
            max-height: 280px;
            overflow-y: auto;
            padding-right: 8px;
        }

        .category-list::-webkit-scrollbar {
            width: 6px;
        }

        .category-list::-webkit-scrollbar-thumb {
            background: #BDD3A7;
            border-radius: 10px;
        }

        .category-list::-webkit-scrollbar-track {
            background: #f5f7f2;
        }

        .category-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 13px 0;
            border-bottom: 1px solid #eeeeee;
        }

        .category-item:last-child {
            border-bottom: none;
        }

        .category-name {
            font-size: 13px;
            font-weight: 500;
            color: #333;
        }

        .category-label {
            font-size: 10px;
            color: #999;
            margin-top: 4px;
        }

        .btn-edit {
            background: #90AD2E;
            color: #123F1B;
            font-size: 11px;
            border: none;
            border-radius: 7px;
            padding: 6px 12px;
        }

        .btn-edit:hover {
            background: #789323;
            color: white;
        }

        .btn-delete {
            background: #f8dddd;
            color: #a52b2b;
            font-size: 11px;
            border: none;
            border-radius: 7px;
            padding: 6px 12px;
        }

        .btn-delete:hover {
            background: #f1c5c5;
            color: #8b2020;
        }

        .empty-category {
            display: none;
            text-align: center;
            padding: 25px 10px;
            color: #888;
            font-size: 12px;
        }

        /* TOAST NOTIFIKASI */
        .toast-custom {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 9999;
            min-width: 300px;
            max-width: 420px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            color: white;
            border-radius: 13px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            animation: toastMasuk 0.4s ease;
        }

        .toast-success {
            background: linear-gradient(120deg, #123F1B, #315c25);
            border: 1px solid #90AD2E;
        }

        .toast-error {
            background: linear-gradient(120deg, #8d3830, #b95043);
            border: 1px solid #e9a39c;
        }

        .toast-icon {
            width: 28px;
            height: 28px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.18);
            border-radius: 50%;
            font-weight: 700;
        }

        .toast-message {
            flex: 1;
            font-size: 12px;
            font-weight: 500;
        }

        .toast-close {
            border: none;
            background: transparent;
            color: white;
            font-size: 20px;
            cursor: pointer;
            opacity: 0.8;
        }

        .toast-close:hover {
            opacity: 1;
        }

        @keyframes toastMasuk {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .toast-hilang {
            opacity: 0;
            transform: translateX(30px);
            transition: 0.3s;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .dashboard-wrapper {
                display: block;
                padding: 10px;
            }

            .sidebar {
                width: 100%;
                border-radius: 15px;
                padding: 20px 0;
            }

            .logo {
                margin-bottom: 20px;
            }

            .menu-link {
                margin: 3px 15px;
                border-radius: 10px;
            }

            .menu-link.active {
                margin-right: 15px;
                padding-right: 25px;
            }

            .logout-link {
                margin-top: 10px;
            }

            .main-content {
                margin-top: 10px;
                padding: 22px;
                border-radius: 15px;
            }

            .topbar {
                gap: 10px;
            }

            .topbar-user {
                font-size: 11px;
                padding: 8px 12px;
            }

            .page-title {
                font-size: 21px;
            }

            .category-item {
                align-items: flex-start;
            }

            .category-item .d-flex {
                flex-shrink: 0;
            }

            .toast-custom {
                left: 15px;
                right: 15px;
                min-width: 0;
                max-width: none;
            }
        }
    </style>
</head>

<body>

<div class="dashboard-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <img src="<?= base_url('assets/img/logo-daunku-putih.png'); ?>" alt="Logo DAUNKU">
            <span>DAUNKU</span>
        </div>

        <div class="menu-title">
            <small style="color: #BDD3A7;">MENU UTAMA</small>
        </div>

        <a href="<?= site_url('dashboard'); ?>" class="menu-link">
            Beranda
        </a>

        <a href="<?= site_url('transaksi/tambah'); ?>" class="menu-link">
            Tambah Transaksi
        </a>

        <a href="<?= site_url('transaksi/riwayat'); ?>" class="menu-link">
            Riwayat Transaksi
        </a>

        <a href="<?= site_url('kategori'); ?>" class="menu-link active">
            Kelola Kategori
        </a>

        <a href="<?= site_url('auth/logout'); ?>"
           class="logout-link"
           onclick="return confirm('Apakah kamu yakin ingin keluar dari DAUNKU?')">
            Keluar
        </a>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <div class="topbar">
            <div class="topbar-title">
                Kelola Kategori
            </div>

            <div class="topbar-user">
                <?= html_escape($nama); ?>
            </div>
        </div>

        <!-- JUDUL HALAMAN -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h3 class="page-title">Kelola Kategori</h3>
                <p class="page-description">
                    Atur kategori pemasukan dan pengeluaranmu.
                </p>
            </div>

        </div>

        <!-- NOTIFIKASI -->
        <?php if ($pesan_sukses): ?>
            <div class="toast-custom toast-success" id="toastNotif">
                <div class="toast-icon">✓</div>
                <div class="toast-message">
                    <?= html_escape($pesan_sukses); ?>
                </div>
                <button class="toast-close" onclick="tutupToast()">&times;</button>
            </div>
        <?php elseif ($pesan_error): ?>
            <div class="toast-custom toast-error" id="toastNotif">
                <div class="toast-icon">!</div>
                <div class="toast-message">
                    <?= html_escape($pesan_error); ?>
                </div>
                <button class="toast-close" onclick="tutupToast()">&times;</button>
            </div>
        <?php endif; ?>

        <!-- PENCARIAN KATEGORI -->
        <div class="search-category">
            <input
                type="text"
                id="cariKategori"
                class="form-control"
                placeholder="Cari nama kategori..."
                oninput="cariKategori()"
            >
        </div>

        <!-- ACCORDION KATEGORI -->
        <div class="accordion" id="accordionKategori">

            <!-- KATEGORI PEMASUKAN -->
            <div class="accordion-item mb-3">

                <h2 class="accordion-header">
                    <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#kategoriPemasukan">
                        Kategori Pemasukan
                    </button>
                </h2>

                <div id="kategoriPemasukan"
                     class="accordion-collapse collapse"
                     data-bs-parent="#accordionKategori">

                    <div class="accordion-body">

                        <div class="category-list">

                            <?php foreach ($kategori_pemasukan as $item): ?>

                                <div class="category-item"
                                     data-nama="<?= html_escape(strtolower($item->nama_kategori)); ?>">

                                    <div>
                                        <div class="category-name">
                                            <?= html_escape($item->nama_kategori); ?>
                                        </div>

                                        <div class="category-label">
                                            <?= is_null($item->id_user) ? 'Kategori bawaan' : 'Kategori saya'; ?>
                                        </div>
                                    </div>

                                    <?php if (!is_null($item->id_user)): ?>
                                        <div class="d-flex gap-2">

                                            <a href="<?= site_url('kategori/edit/'.$item->id_kategori); ?>"
                                               class="btn btn-edit btn-sm">
                                                Edit
                                            </a>

                                            <a href="<?= site_url('kategori/hapus/'.$item->id_kategori); ?>"
                                               class="btn btn-delete btn-sm"
                                               onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                                Hapus
                                            </a>

                                        </div>
                                    <?php endif; ?>

                                </div>

                            <?php endforeach; ?>

                        </div>

                        <div class="empty-category" id="kosongPemasukan">
                            Kategori tidak ditemukan.
                        </div>

                    </div>
                </div>
            </div>

            <!-- KATEGORI PENGELUARAN -->
            <div class="accordion-item mb-3">

                <h2 class="accordion-header">
                    <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#kategoriPengeluaran">
                        Kategori Pengeluaran
                    </button>
                </h2>

                <div id="kategoriPengeluaran"
                     class="accordion-collapse collapse"
                     data-bs-parent="#accordionKategori">

                    <div class="accordion-body">

                        <div class="category-list">

                            <?php foreach ($kategori_pengeluaran as $item): ?>

                                <div class="category-item"
                                     data-nama="<?= html_escape(strtolower($item->nama_kategori)); ?>">

                                    <div>
                                        <div class="category-name">
                                            <?= html_escape($item->nama_kategori); ?>
                                        </div>

                                        <div class="category-label">
                                            <?= is_null($item->id_user) ? 'Kategori bawaan' : 'Kategori saya'; ?>
                                        </div>
                                    </div>

                                    <?php if (!is_null($item->id_user)): ?>
                                        <div class="d-flex gap-2">

                                            <a href="<?= site_url('kategori/edit/'.$item->id_kategori); ?>"
                                               class="btn btn-edit btn-sm">
                                                Edit
                                            </a>

                                            <a href="<?= site_url('kategori/hapus/'.$item->id_kategori); ?>"
                                               class="btn btn-delete btn-sm"
                                               onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                                Hapus
                                            </a>

                                        </div>
                                    <?php endif; ?>

                                </div>

                            <?php endforeach; ?>

                        </div>

                        <div class="empty-category" id="kosongPengeluaran">
                            Kategori tidak ditemukan.
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function cariKategori() {
    const keyword = document.getElementById('cariKategori').value.toLowerCase().trim();

    const daftarPemasukan = document.querySelectorAll('#kategoriPemasukan .category-item');
    const daftarPengeluaran = document.querySelectorAll('#kategoriPengeluaran .category-item');

    let jumlahPemasukan = 0;
    let jumlahPengeluaran = 0;

    daftarPemasukan.forEach(function(item) {
        const nama = item.dataset.nama;
        const cocok = nama.includes(keyword);

        item.style.display = cocok ? 'flex' : 'none';

        if (cocok) jumlahPemasukan++;
    });

    daftarPengeluaran.forEach(function(item) {
        const nama = item.dataset.nama;
        const cocok = nama.includes(keyword);

        item.style.display = cocok ? 'flex' : 'none';

        if (cocok) jumlahPengeluaran++;
    });

    document.getElementById('kosongPemasukan').style.display =
        jumlahPemasukan === 0 ? 'block' : 'none';

    document.getElementById('kosongPengeluaran').style.display =
        jumlahPengeluaran === 0 ? 'block' : 'none';
}

function tutupToast() {
    const toast = document.getElementById('toastNotif');

    if (toast) {
        toast.classList.add('toast-hilang');

        setTimeout(function() {
            toast.remove();
        }, 300);
    }
}

setTimeout(function() {
    tutupToast();
}, 4000);
</script>

</body>
</html>