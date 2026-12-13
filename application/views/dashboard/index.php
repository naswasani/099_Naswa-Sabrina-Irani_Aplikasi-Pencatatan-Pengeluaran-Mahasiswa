<?php
$nama = $this->session->userdata('nama_lengkap');

$total_pemasukan = $ringkasan_alltime->total_pemasukan;
$total_pengeluaran = $ringkasan_alltime->total_pengeluaran;
$saldo = $ringkasan_alltime->saldo;
$jumlah_transaksi = $ringkasan_alltime->jumlah_transaksi;

$pesan_sukses = $this->session->flashdata('success');
$pesan_error = $this->session->flashdata('error');

function rupiah_daunku($nominal)
{
    return 'Rp ' . number_format($nominal, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - DAUNKU</title>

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
            background: rgba(144, 173, 46, 0.10);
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
            color: #ffffff;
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
            background: #ffffff;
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

        /* SAPAAN */
        .welcome {
            position: relative;
            padding: 25px 28px;
            margin-bottom: 25px;
            border-radius: 20px;
            background: linear-gradient(110deg, #eaf0dc, #f8f7ef);
            border: 1px solid #dfe8d1;
            box-shadow: 0 5px 16px rgba(18,63,27,0.07);
            overflow: hidden;
        }

        .welcome::after {
            content: "";
            position: absolute;
            width: 150px;
            height: 150px;
            right: -35px;
            top: -60px;
            border: 20px solid rgba(144,173,46,0.12);
            border-radius: 50%;
        }

        .welcome::before {
            content: "";
            position: absolute;
            width: 90px;
            height: 90px;
            right: 75px;
            bottom: -65px;
            background: rgba(189,211,167,0.35);
            border-radius: 50%;
        }

        .welcome h3 {
            color: #123F1B;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .welcome p {
            color: #687963;
            font-size: 13px;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        .welcome-decoration {
            position: absolute;
            right: 28px;
            bottom: 18px;
            color: #90AD2E;
            font-size: 30px;
            opacity: 0.7;
        }

        /* JUDUL BAGIAN */
        .section-title {
            font-size: 17px;
            font-weight: 700;
            color: #123F1B;
            margin-bottom: 7px;
        }

        .section-subtitle {
            color: #92968a;
            font-size: 12px;
            margin-bottom: 18px;
            line-height: 1.7;
        }

        /* KARTU SALDO */
        .balance-card {
            position: relative;
            overflow: hidden;
            padding: 27px 30px;
            border-radius: 20px;
            color: white;
            background: linear-gradient(115deg, #123F1B, #285C32);
            box-shadow:
                0 12px 24px rgba(18,63,27,0.20),
                0 5px 0 rgba(18,63,27,0.08);
            margin-bottom: 25px;
        }

        .balance-card::before {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border: 35px solid rgba(189,211,167,0.08);
            border-radius: 50%;
            right: -70px;
            top: -150px;
        }

        .balance-card::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(144,173,46,0.10);
            right: 90px;
            bottom: -130px;
        }

        .balance-label {
            color: #BDD3A7;
            font-size: 13px;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .balance-value {
            color: white;
            font-size: 29px;
            font-weight: 700;
            margin: 0;
            overflow-wrap: anywhere;
            position: relative;
            z-index: 1;
        }

        .balance-decoration {
            position: absolute;
            right: 30px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(189,211,167,0.22);
            font-size: 75px;
            font-weight: 700;
            z-index: 1;
        }

        /* KARTU RINGKASAN */
        .summary-card {
            background: #ffffff;
            border: 1px solid #e9e9dd;
            border-radius: 17px;
            padding: 21px;
            height: 100%;
            min-height: 120px;
            box-shadow: 0 5px 13px rgba(35,65,31,0.07);
            transition: 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .summary-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(35,65,31,0.12);
        }

        .summary-card::after {
            content: "";
            position: absolute;
            width: 75px;
            height: 75px;
            right: -35px;
            bottom: -42px;
            background: #BDD3A7;
            opacity: 0.22;
            border-radius: 50%;
        }

        .summary-card p {
            font-size: 12px;
            color: #858b7e;
            margin-bottom: 10px;
        }

        .summary-card h4 {
            font-size: 19px;
            font-weight: 700;
            overflow-wrap: anywhere;
            margin: 0;
        }

        .green-text {
            color: #315c25;
        }

        /* PANEL TRANSAKSI */
        .content-card {
            background: #ffffff;
            border: 1px solid #e9e9dd;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 6px 16px rgba(35,65,31,0.07);
        }

        .transaction-table {
            width: 100%;
            border-collapse: collapse;
        }

        .transaction-table th {
            color: #899080;
            background: #f5f7ef;
            font-size: 11px;
            font-weight: 600;
            padding: 13px 12px;
            border-bottom: 1px solid #e8ebdf;
            white-space: nowrap;
        }

        .transaction-table th:first-child {
            border-radius: 8px 0 0 8px;
        }

        .transaction-table th:last-child {
            border-radius: 0 8px 8px 0;
        }

        .transaction-table td {
            font-size: 12px;
            color: #555e51;
            padding: 16px 12px;
            border-bottom: 1px solid #f0f1e9;
            vertical-align: middle;
        }

        .transaction-table tr:last-child td {
            border-bottom: none;
        }

        .badge-income {
            background: #e7f1df;
            color: #315c25;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .badge-expense {
            background: #f9e9df;
            color: #bd633d;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .empty-data {
            text-align: center;
            color: #999;
            font-size: 12px;
            padding: 30px 10px !important;
        }

        .text-income {
            color: #315c25 !important;
            font-weight: 600;
        }

        .text-expense {
            color: #c46a43 !important;
            font-weight: 600;
        }

        .view-all {
            color: #315c25;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }

        .view-all:hover {
            color: #90AD2E;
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

            .welcome {
                padding: 22px;
            }

            .welcome h3 {
                font-size: 21px;
            }

            .balance-card {
                padding: 24px;
            }

            .balance-value {
                font-size: 24px;
            }

            .balance-decoration {
                font-size: 55px;
                right: 15px;
            }

            .summary-card {
                min-height: 110px;
            }

            .transaction-table {
                min-width: 600px;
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

        <a href="<?= site_url('dashboard'); ?>" class="menu-link active">
            Beranda
        </a>

        <a href="<?= site_url('transaksi/tambah'); ?>" class="menu-link">
            Tambah Transaksi
        </a>

        <a href="<?= site_url('transaksi/riwayat'); ?>" class="menu-link">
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
            <div class="topbar-title">Beranda</div>

            <div class="topbar-user">
                <?= html_escape($nama); ?>
            </div>
        </div>

        <!-- SAPAAN -->
        <div class="welcome">
            <h3>Halo, <?= html_escape($nama); ?>! 👋</h3>
            <p>Selamat datang kembali. Yuk, kelola keuanganmu hari ini.</p>
            <div class="welcome-decoration">✦</div>
        </div>

        <!-- SISA SALDO -->
        <div class="balance-card">
            <div class="balance-label">Sisa Saldo Keseluruhan</div>
            <h2 class="balance-value">
                <?= rupiah_daunku($saldo); ?>
            </h2>
            <div class="balance-decoration">✦</div>
        </div>

        <!-- RINGKASAN -->
        <h5 class="section-title">Ringkasan Keuangan</h5>
        <p class="section-subtitle">
            Rekap seluruh pemasukan dan pengeluaranmu.
        </p>

        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="summary-card">
                    <p>Total Pemasukan</p>
                    <h4 class="text-success">
                        <?= rupiah_daunku($total_pemasukan); ?>
                    </h4>
                </div>
            </div>

            <div class="col-md-4">
                <div class="summary-card">
                    <p>Total Pengeluaran</p>
                    <h4 class="text-danger">
                        <?= rupiah_daunku($total_pengeluaran); ?>
                    </h4>
                </div>
            </div>

            <div class="col-md-4">
                <div class="summary-card">
                    <p>Jumlah Transaksi</p>
                    <h4 class="green-text">
                        <?= number_format($jumlah_transaksi, 0, ',', '.'); ?>
                    </h4>
                </div>
            </div>

        </div>

        <!-- TRANSAKSI TERAKHIR -->
        <div class="content-card">

            <h5 class="section-title mb-1">Transaksi Terakhir</h5>

            <p class="section-subtitle">
                Tiga transaksi terbaru yang kamu catat.
            </p>

            <div class="table-responsive">
                <table class="transaction-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th>Jenis</th>
                            <th>Nominal</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($transaksi_terbaru)) : ?>

                            <?php foreach ($transaksi_terbaru as $trx) : ?>
                                <tr>
                                    <td>
                                        <?= date('d/m/Y', strtotime($trx->tanggal)); ?>
                                    </td>

                                    <td>
                                        <?= html_escape($trx->nama_kategori); ?>
                                    </td>

                                    <td>
                                        <?= html_escape($trx->keterangan); ?>
                                    </td>

                                    <td>
                                        <?php if ($trx->jenis_transaksi == 'pemasukan') : ?>
                                            <span class="badge-income">Pemasukan</span>
                                        <?php else : ?>
                                            <span class="badge-expense">Pengeluaran</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="<?= $trx->jenis_transaksi == 'pemasukan' ? 'text-income' : 'text-expense'; ?>">
                                        <?= rupiah_daunku($trx->nominal); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="5" class="empty-data">
                                    Belum ada transaksi yang dicatat.
                                </td>
                            </tr>

                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="text-end mt-3">
                <a href="<?= site_url('transaksi/riwayat'); ?>" class="view-all">
                    Lihat Semua Transaksi →
                </a>
            </div>

        </div>

    </main>
</div>

<!-- NOTIFIKASI -->
<?php if ($pesan_sukses) : ?>
    <div class="daunku-toast success" id="daunkuToast">
        <div class="toast-symbol">✓</div>
        <div class="toast-message"><?= html_escape($pesan_sukses); ?></div>
        <button type="button" class="toast-close" onclick="tutupToast()">×</button>
    </div>
<?php elseif ($pesan_error) : ?>
    <div class="daunku-toast error" id="daunkuToast">
        <div class="toast-symbol">!</div>
        <div class="toast-message"><?= $pesan_error; ?></div>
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