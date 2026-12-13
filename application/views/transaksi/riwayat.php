<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$nama = $this->session->userdata('nama_lengkap');
$pesan_sukses = $this->session->flashdata('success');
$pesan_error = $this->session->flashdata('error');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - DAUNKU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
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
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(144,173,46,0.10);
            bottom: -120px;
            left: -100px;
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
            transition: 0.25s ease;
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
            box-shadow: -4px 5px 15px rgba(0,0,0,0.10);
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

        /* KONTEN */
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
        }

        .topbar-title {
            font-size: 13px;
            color: #777;
        }

        .topbar-user {
            font-size: 13px;
            font-weight: 600;
            color: #123F1B;
            background: rgba(189,211,167,0.35);
            border: 1px solid rgba(144,173,46,0.2);
            border-radius: 30px;
            padding: 9px 17px;
        }

        /* JUDUL */
        .page-heading {
            margin-bottom: 25px;
        }

        .page-title {
            color: #123F1B;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .page-description {
            color: #858b7e;
            font-size: 12px;
            margin: 0;
            line-height: 1.7;
        }

        /* FILTER */
        .filter-card {
            background: #fff;
            border: 1px solid #e5e9dc;
            border-radius: 17px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 5px 14px rgba(35,65,31,0.06);
        }

        .filter-title {
            color: #123F1B;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 17px;
        }

        .form-label {
            color: #52604e;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            padding: 11px 13px;
            border-radius: 10px;
            font-size: 12px;
            border: 1px solid #dce5d8;
            background-color: #fff;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #90AD2E;
            box-shadow: 0 0 0 0.2rem rgba(144,173,46,0.15);
        }

        .btn-search {
            background: #123F1B;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 11px 18px;
            font-size: 12px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-search:hover {
            background: #315c25;
            color: white;
        }

        .btn-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #eaf0df;
            color: #315c25;
            border-radius: 10px;
            padding: 11px 17px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-reset:hover {
            background: #dce7c9;
            color: #123F1B;
        }

        /* TABEL */
        .table-card {
            background: white;
            border: 1px solid #e5e9dc;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 6px 16px rgba(35,65,31,0.07);
        }

        .table-heading {
            color: #123F1B;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .table-description {
            color: #92968a;
            font-size: 11px;
            margin-bottom: 18px;
        }

        .table-scroll {
            max-height: 370px;
            overflow-y: auto;
            overflow-x: auto;
            border: 1px solid #edf0e7;
            border-radius: 11px;
        }

        .transaction-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
            font-size: 11px;
        }

        .transaction-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #123F1B;
            color: white;
            font-size: 10px;
            font-weight: 600;
            padding: 14px 12px;
            white-space: nowrap;
            border: none;
        }

        .transaction-table tbody td {
            color: #555e51;
            padding: 14px 12px;
            border-bottom: 1px solid #f0f1e9;
            vertical-align: middle;
        }

        .transaction-table tbody tr:last-child td {
            border-bottom: none;
        }

        .transaction-table tbody tr:hover {
            background: #fafbf6;
        }

        .badge-income {
            display: inline-block;
            background: #e7f1df;
            color: #315c25;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge-expense {
            display: inline-block;
            background: #f9e9df;
            color: #bd633d;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .income-amount {
            color: #315c25;
            font-weight: 700;
            white-space: nowrap;
        }

        .expense-amount {
            color: #c46a43;
            font-weight: 700;
            white-space: nowrap;
        }

        .btn-edit {
            display: inline-block;
            background: #e8f0df;
            color: #315c25;
            border: none;
            border-radius: 8px;
            padding: 7px 11px;
            font-size: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-edit:hover {
            background: #d5e5c7;
            color: #123F1B;
        }

        .btn-hapus {
            background: #fbe8e5;
            color: #bd493b;
            border: none;
            border-radius: 8px;
            padding: 7px 11px;
            font-size: 10px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-hapus:hover {
            background: #f4d4cf;
            color: #a52e22;
        }

        .empty-state {
            text-align: center;
            padding: 45px 15px !important;
            color: #92968a !important;
            font-size: 12px;
        }

        .empty-state strong {
            display: block;
            color: #123F1B;
            font-size: 14px;
            margin-bottom: 7px;
        }

        .table-footer {
            color: #92968a;
            font-size: 11px;
            margin-top: 15px;
            margin-bottom: 0;
        }

        /* NOTIFIKASI */
        .daunku-toast {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 280px;
            max-width: 420px;
            padding: 15px 18px;
            border-radius: 14px;
            color: white;
            box-shadow: 0 10px 28px rgba(0,0,0,0.18);
            animation: toastMasuk 0.4s ease;
            transition: 0.3s;
        }

        .daunku-toast.success {
            background: linear-gradient(110deg, #123F1B, #315c25);
            border: 1px solid #90AD2E;
        }

        .daunku-toast.error {
            background: linear-gradient(110deg, #8d3830, #b95043);
            border: 1px solid #e8a49a;
        }

        .toast-symbol {
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(255,255,255,0.18);
            border-radius: 50%;
            font-size: 17px;
            font-weight: 700;
        }

        .toast-message {
            font-size: 12px;
            font-weight: 500;
            flex: 1;
            line-height: 1.6;
        }

        .toast-close {
            border: none;
            background: transparent;
            color: white;
            font-size: 20px;
            opacity: 0.8;
            cursor: pointer;
        }

        @keyframes toastMasuk {
            from {
                opacity: 0;
                transform: translateY(-12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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
                padding: 20px;
                border-radius: 15px;
            }

            .topbar {
                gap: 10px;
            }

            .page-title {
                font-size: 22px;
            }

            .filter-card,
            .table-card {
                padding: 17px;
            }

            .filter-buttons {
                width: 100%;
            }

            .filter-buttons button,
            .filter-buttons a {
                flex: 1;
            }

            .transaction-table {
                min-width: 750px;
            }

            .daunku-toast {
                left: 15px;
                right: 15px;
                top: 15px;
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

        <a href="<?= site_url('transaksi/riwayat'); ?>" class="menu-link active">
            Riwayat Transaksi
        </a>

        <a href="<?= site_url('kategori'); ?>" class="menu-link">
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
            <div class="topbar-title">Riwayat Transaksi</div>

            <div class="topbar-user">
                <?= html_escape($nama); ?>
            </div>
        </div>

        <!-- JUDUL HALAMAN -->
        <div class="page-heading">
            <h1 class="page-title">Riwayat Transaksi</h1>
            <p class="page-description">
                Lihat dan cari seluruh catatan pemasukan serta pengeluaranmu.
            </p>
        </div>

        <!-- FILTER DAN PENCARIAN -->
        <div class="filter-card">

            <h6 class="filter-title">Cari dan Filter Transaksi</h6>

            <form action="<?= site_url('transaksi/riwayat'); ?>" method="get">

                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label">Cari Transaksi</label>
                        <input
                            type="text"
                            name="keyword"
                            class="form-control"
                            placeholder="Cari keterangan atau kategori..."
                            value="<?= html_escape($keyword); ?>"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Jenis Transaksi</label>
                        <select name="jenis" class="form-select">
                            <option value="" <?= $jenis == '' ? 'selected' : ''; ?>>
                                Semua Transaksi
                            </option>
                            <option value="pemasukan" <?= $jenis == 'pemasukan' ? 'selected' : ''; ?>>
                                Pemasukan
                            </option>
                            <option value="pengeluaran" <?= $jenis == 'pengeluaran' ? 'selected' : ''; ?>>
                                Pengeluaran
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Periode</label>
                        <select name="periode" class="form-select">
                            <option value="semua" <?= $periode == 'semua' ? 'selected' : ''; ?>>
                                Semua Waktu
                            </option>
                            <option value="harian" <?= $periode == 'harian' ? 'selected' : ''; ?>>
                                Hari Ini
                            </option>
                            <option value="mingguan" <?= $periode == 'mingguan' ? 'selected' : ''; ?>>
                                Minggu Ini
                            </option>
                            <option value="bulanan" <?= $periode == 'bulanan' ? 'selected' : ''; ?>>
                                Bulan Ini
                            </option>
                            <option value="tahunan" <?= $periode == 'tahunan' ? 'selected' : ''; ?>>
                                Tahun Ini
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2 filter-buttons">
                        <button type="submit" class="btn-search">
                            Cari
                        </button>

                        <a href="<?= site_url('transaksi/riwayat'); ?>" class="btn-reset">
                            Reset
                        </a>
                    </div>

                </div>

            </form>
        </div>

        <!-- DAFTAR TRANSAKSI -->
        <div class="table-card">

            <h5 class="table-heading">Daftar Transaksi</h5>
            <p class="table-description">
                Berikut catatan transaksi berdasarkan pencarian dan filter yang dipilih.
            </p>

            <div class="table-scroll">
                <table class="transaction-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th>Nominal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($transaksi)): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($transaksi as $item): ?>
                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= date('d/m/Y', strtotime($item->tanggal)); ?>
                                    </td>

                                    <td>
                                        <?php if ($item->jenis_transaksi == 'pemasukan'): ?>
                                            <span class="badge-income">Pemasukan</span>
                                        <?php else: ?>
                                            <span class="badge-expense">Pengeluaran</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= html_escape($item->nama_kategori); ?>
                                    </td>

                                    <td>
                                        <?= html_escape($item->keterangan); ?>
                                    </td>

                                    <td>
                                        <?php if ($item->jenis_transaksi == 'pemasukan'): ?>
                                            <span class="income-amount">
                                                + Rp <?= number_format($item->nominal, 0, ',', '.'); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="expense-amount">
                                                - Rp <?= number_format($item->nominal, 0, ',', '.'); ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">

                                            <a href="<?= site_url('transaksi/edit/'.$item->id_transaksi); ?>"
                                               class="btn-edit">
                                                Edit
                                            </a>

                                            <form action="<?= site_url('transaksi/hapus/'.$item->id_transaksi); ?>"
                                                  method="post"
                                                  onsubmit="return confirm('Apakah kamu yakin ingin menghapus transaksi ini?')">

                                                <button type="submit" class="btn-hapus">
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="empty-state">
                                    <strong>Belum Ada Transaksi</strong>
                                    Transaksi yang kamu cari belum tersedia.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

            <p class="table-footer">
                Total transaksi ditampilkan: <?= count($transaksi); ?> data
            </p>

        </div>

    </main>
</div>

<!-- NOTIFIKASI -->
<?php if ($pesan_sukses): ?>
    <div class="daunku-toast success" id="daunkuToast">
        <div class="toast-symbol">✓</div>
        <div class="toast-message">
            <?= html_escape($pesan_sukses); ?>
        </div>
        <button type="button" class="toast-close" onclick="tutupToast()">×</button>
    </div>

<?php elseif ($pesan_error): ?>
    <div class="daunku-toast error" id="daunkuToast">
        <div class="toast-symbol">!</div>
        <div class="toast-message">
            <?= html_escape(strip_tags($pesan_error)); ?>
        </div>
        <button type="button" class="toast-close" onclick="tutupToast()">×</button>
    </div>
<?php endif; ?>

<script>
    function tutupToast() {
        const toast = document.getElementById('daunkuToast');

        if (toast) {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-10px)';

            setTimeout(function() {
                toast.remove();
            }, 300);
        }
    }

    const toast = document.getElementById('daunkuToast');

    if (toast) {
        setTimeout(tutupToast, 4000);
    }
</script>

</body>
</html>