<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$nama = $this->session->userdata('nama_lengkap');
$jenis = $transaksi->jenis_transaksi;

$nominal_awal = set_value('nominal', $transaksi->nominal);
$nominal_tampil = number_format((float) $nominal_awal, 0, ',', '.');

$pesan_error = $this->session->flashdata('error');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi - DAUNKU</title>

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

        /* TOPBAR */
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
            margin-bottom: 22px;
        }

        .page-title {
            color: #123F1B;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .page-description {
            color: #92968a;
            font-size: 12px;
            margin-bottom: 0;
            line-height: 1.7;
        }

        /* FORM CARD */
        .form-card {
            background: #ffffff;
            border: 1px solid #e9e9dd;
            border-radius: 18px;
            padding: 28px;
            max-width: 780px;
            box-shadow: 0 6px 16px rgba(35,65,31,0.07);
        }

        .form-card-title {
            color: #123F1B;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .form-card-description {
            color: #92968a;
            font-size: 11px;
            margin-bottom: 25px;
        }

        .form-label {
            color: #24452a;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-control,
        .form-select {
            border: 1px solid #dce5d8;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 12px;
            color: #555e51;
            background-color: #fff;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #90AD2E;
            box-shadow: 0 0 0 0.15rem rgba(144,173,46,0.15);
        }

        .form-control:disabled {
            background: #f2f5ed;
            color: #315c25;
            font-weight: 600;
            opacity: 1;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 95px;
        }

        .form-hint {
            color: #999e91;
            font-size: 10px;
            margin-top: 6px;
        }

        /* TOMBOL */
        .btn-simpan {
            background: #123F1B;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px 22px;
            font-size: 12px;
            font-weight: 600;
            transition: 0.25s;
        }

        .btn-simpan:hover {
            background: #315c25;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(18,63,27,0.15);
        }

        .btn-batal {
            display: inline-block;
            background: #edf2e9;
            color: #123F1B;
            border: 1px solid #dfe8d7;
            border-radius: 10px;
            padding: 12px 22px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.25s;
        }

        .btn-batal:hover {
            background: #dfe9d8;
            color: #123F1B;
        }

        /* NOTIFIKASI ERROR */
        .alert-danger {
            border: 1px solid #f0c8c1;
            background: #fff1ee;
            color: #a94438;
            border-radius: 10px;
            font-size: 12px;
            padding: 13px 16px;
        }

        .alert-danger ul {
            margin-bottom: 0;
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
                font-size: 21px;
            }

            .form-card {
                padding: 20px;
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

        <!-- JUDUL -->
        <div class="page-heading">
            <h1 class="page-title">Edit Transaksi</h1>

            <p class="page-description">
                Ubah informasi transaksi yang sudah kamu catat.
            </p>
        </div>

        <!-- FORM EDIT -->
        <div class="form-card">

            <h5 class="form-card-title">Informasi Transaksi</h5>

            <p class="form-card-description">
                Pastikan informasi yang kamu ubah sudah benar sebelum disimpan.
            </p>

            <?php if ($pesan_error): ?>
                <div class="alert alert-danger">
                    <?= html_escape($pesan_error); ?>
                </div>
            <?php endif; ?>

            <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

            <form method="post"
                  action="<?= site_url('transaksi/edit/'.$transaksi->id_transaksi); ?>">

                <!-- JENIS TRANSAKSI -->
                <div class="mb-4">
                    <label class="form-label">Jenis Transaksi</label>

                    <input type="text"
                           class="form-control"
                           value="<?= ucfirst(html_escape($jenis)); ?>"
                           disabled>
                </div>

                <!-- TANGGAL -->
                <div class="mb-4">
                    <label class="form-label">Tanggal</label>

                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="<?= set_value('tanggal', $transaksi->tanggal); ?>"
                           required>
                </div>

                <!-- KATEGORI -->
                <div class="mb-4">
                    <label class="form-label">Kategori</label>

                    <select name="id_kategori" class="form-select" required>

                        <?php foreach ($kategori as $k): ?>

                            <option value="<?= $k->id_kategori; ?>"
                                <?= set_select(
                                    'id_kategori',
                                    $k->id_kategori,
                                    $k->id_kategori == $transaksi->id_kategori
                                ); ?>>

                                <?= html_escape($k->nama_kategori); ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <!-- KETERANGAN -->
                <div class="mb-4">
                    <label class="form-label">Keterangan</label>

                    <textarea name="keterangan"
                              class="form-control"
                              rows="3"
                              required><?= html_escape(
                                  set_value('keterangan', $transaksi->keterangan)
                              ); ?></textarea>
                </div>

                <!-- NOMINAL -->
                <div class="mb-4">
                    <label class="form-label">Nominal (Rp)</label>

                    <input
                        type="text"
                        id="nominal_tampil"
                        class="form-control"
                        inputmode="numeric"
                        autocomplete="off"
                        value="<?= html_escape($nominal_tampil); ?>"
                        placeholder="Contoh: 15.000"
                        required
                    >

                    <input
                        type="hidden"
                        name="nominal"
                        id="nominal"
                        value="<?= html_escape($nominal_awal); ?>"
                    >

                    <div class="form-hint">
                        Masukkan nominal dalam angka. Pemisah ribuan akan ditampilkan otomatis.
                    </div>
                </div>

                <!-- TOMBOL -->
                <div class="d-flex gap-2 flex-wrap">

                    <button type="submit" class="btn-simpan">
                        Simpan Perubahan
                    </button>

                    <a href="<?= site_url('transaksi/riwayat'); ?>"
                       class="btn-batal">
                        Batal
                    </a>

                </div>

            </form>

        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const nominalTampil = document.getElementById('nominal_tampil');
const nominalAsli = document.getElementById('nominal');

nominalTampil.addEventListener('input', function() {

    let angka = this.value.replace(/\D/g, '');

    nominalAsli.value = angka;

    if (angka === '') {
        this.value = '';
        return;
    }

    this.value = new Intl.NumberFormat('id-ID').format(angka);

});

// Pastikan nilai nominal tersimpan sebagai angka murni
document.querySelector('form').addEventListener('submit', function() {
    nominalAsli.value = nominalTampil.value.replace(/\D/g, '');
});
</script>

</body>
</html>