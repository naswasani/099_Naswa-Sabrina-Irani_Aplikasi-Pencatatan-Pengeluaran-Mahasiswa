<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengeluaran - DAUNKU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #123F1B;
            min-height: 100vh;
            padding: 25px;
        }

        .wrapper {
            display: flex;
            gap: 20px;
            min-height: calc(100vh - 50px);
        }

        .sidebar {
            width: 245px;
            flex-shrink: 0;
            background: #123F1B;
            color: white;
            padding: 30px 18px;
        }

        .brand {
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 8px;
            padding-left: 12px;
        }

        .tagline {
            font-size: 10px;
            color: #BDD3A7;
            padding-left: 12px;
            margin-bottom: 45px;
        }

        .menu-link {
            display: block;
            text-decoration: none;
            color: white;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 12px;
            font-size: 13px;
            transition: 0.2s;
        }

        .menu-link:hover {
            background: #90AD2E;
            color: white;
        }

        .menu-link.active {
            background: white;
            color: #123F1B;
            font-weight: 600;
        }

        .main-content {
            background: white;
            border-radius: 22px;
            padding: 35px;
            flex: 1;
            min-width: 0;
        }

        .page-title {
            font-size: 25px;
            font-weight: 700;
            color: #123F1B;
            margin-bottom: 8px;
        }

        .page-description {
            color: #777;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .form-card {
            background: white;
            border: 1px solid #e8eee4;
            border-radius: 16px;
            padding: 28px;
            max-width: 700px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #123F1B;
            margin-bottom: 9px;
        }

        .form-control,
        .form-select {
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            border: 1px solid #dce5d8;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #90AD2E;
            box-shadow: 0 0 0 0.2rem rgba(144, 173, 46, 0.15);
        }

        .btn-save {
            background: #123F1B;
            color: white;
            padding: 11px 25px;
            border-radius: 10px;
            font-size: 13px;
            border: none;
        }

        .btn-save:hover {
            background: #90AD2E;
            color: white;
        }

        .btn-reset {
            background: #f0f2ed;
            color: #555;
            padding: 11px 25px;
            border-radius: 10px;
            font-size: 13px;
            text-decoration: none;
            border: none;
        }

        .btn-reset:hover {
            background: #e2e8dc;
            color: #123F1B;
        }

        .alert {
            font-size: 13px;
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                border-radius: 15px;
            }

            .main-content {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">DAUNKU</div>
        <div class="tagline">Atur Uangmu, Kelola Masa Depanmu.</div>

        <nav>
            <a href="<?= site_url('dashboard'); ?>" class="menu-link">Beranda</a>

            <a href="<?= site_url('transaksi/pemasukan'); ?>" class="menu-link">Pemasukan</a>

            <a href="<?= site_url('transaksi/pengeluaran'); ?>" class="menu-link active">Pengeluaran</a>

            <a href="<?= site_url('transaksi/riwayat'); ?>" class="menu-link">Riwayat Transaksi</a>

            <a href="<?= site_url('kategori'); ?>" class="menu-link">Kelola Kategori</a>

            <a href="<?= site_url('auth/logout'); ?>"
               class="menu-link"
               onclick="return confirm('Apakah kamu yakin ingin keluar dari DAUNKU?')">
                Keluar
            </a>
        </nav>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <h1 class="page-title">Tambah Pengeluaran</h1>

        <p class="page-description">
            Catat setiap uang yang kamu keluarkan agar pengeluaranmu tetap terkontrol.
        </p>


        <!-- PESAN -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>


        <div class="form-card">

            <?= form_open('transaksi/tambah_pengeluaran'); ?>

                <!-- TANGGAL -->
                <div class="mb-4">

                    <label class="form-label">Tanggal Pengeluaran</label>

                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="<?= set_value('tanggal', date('Y-m-d')); ?>"
                        required
                    >

                    <?= form_error('tanggal', '<small class="text-danger">', '</small>'); ?>

                </div>


                <!-- KATEGORI -->
                <div class="mb-4">

                    <label class="form-label">Kategori Pengeluaran</label>

                    <select name="id_kategori" class="form-select" required>

                        <option value="">-- Pilih Kategori --</option>

                        <?php foreach ($kategori as $item): ?>

                            <option
                                value="<?= $item->id_kategori; ?>"
                                <?= set_select('id_kategori', $item->id_kategori); ?>
                            >
                                <?= html_escape($item->nama_kategori); ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <?= form_error('id_kategori', '<small class="text-danger">', '</small>'); ?>

                </div>


                <!-- KETERANGAN -->
                <div class="mb-4">

                    <label class="form-label">Keterangan</label>

                    <textarea
                        name="keterangan"
                        class="form-control"
                        rows="3"
                        placeholder="Contoh: Membeli makan siang"
                        required
                    ><?= set_value('keterangan'); ?></textarea>

                    <?= form_error('keterangan', '<small class="text-danger">', '</small>'); ?>

                </div>


                <!-- NOMINAL -->
                <div class="mb-4">

                    <label class="form-label">Nominal Pengeluaran (Rp)</label>

                    <input
                        type="number"
                        name="nominal"
                        class="form-control"
                        placeholder="Contoh: 25000"
                        min="1"
                        step="1"
                        value="<?= set_value('nominal'); ?>"
                        required
                    >

                    <?= form_error('nominal', '<small class="text-danger">', '</small>'); ?>

                </div>


                <!-- TOMBOL -->
                <div class="d-flex gap-2 flex-wrap">

                    <button type="submit" class="btn btn-save">
                        Simpan Pengeluaran
                    </button>

                    <button type="reset" class="btn-reset">
                        Reset
                    </button>

                </div>

            <?= form_close(); ?>

        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>