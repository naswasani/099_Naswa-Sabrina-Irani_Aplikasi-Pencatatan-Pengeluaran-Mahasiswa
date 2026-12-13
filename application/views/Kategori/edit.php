<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$nama = $this->session->userdata('nama_lengkap');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - DAUNKU</title>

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

        /* TOPBAR */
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

        /* JUDUL */
        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #123F1B;
            margin-bottom: 8px;
        }

        .page-description {
            color: #888;
            font-size: 13px;
            margin-bottom: 30px;
        }

        /* FORM */
        .form-card {
            background: white;
            border: 1px solid #e8eee4;
            border-radius: 17px;
            padding: 28px;
            max-width: 650px;
            box-shadow: 0 5px 18px rgba(18,63,27,0.05);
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
            box-shadow: 0 0 0 0.2rem rgba(144,173,46,0.15);
        }

        .text-danger {
            display: block;
            font-size: 11px;
            margin-top: 6px;
        }

        .btn-save {
            background: #123F1B;
            color: white;
            padding: 11px 25px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 500;
            border: none;
            transition: 0.2s;
        }

        .btn-save:hover {
            background: #90AD2E;
            color: #123F1B;
        }

        .btn-cancel {
            background: #eef1e9;
            color: #555;
            padding: 11px 25px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-cancel:hover {
            background: #e2e8dc;
            color: #123F1B;
        }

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

            .form-card {
                padding: 20px;
                max-width: 100%;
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

        <!-- TOPBAR -->
        <div class="topbar">
            <div class="topbar-title">
                Kelola Kategori
            </div>

            <div class="topbar-user">
                <?= html_escape($nama); ?>
            </div>
        </div>

        <!-- JUDUL -->
        <h1 class="page-title">Edit Kategori</h1>

        <p class="page-description">
            Ubah informasi kategori sesuai kebutuhanmu.
        </p>

        <!-- FORM EDIT -->
        <div class="form-card">

            <?= form_open('kategori/edit/'.$kategori->id_kategori); ?>

                <div class="mb-4">

                    <label class="form-label">Nama Kategori</label>

                    <input
                        type="text"
                        name="nama_kategori"
                        class="form-control"
                        value="<?= set_value('nama_kategori', $kategori->nama_kategori); ?>"
                        placeholder="Masukkan nama kategori"
                        required
                    >

                    <?= form_error('nama_kategori', '<small class="text-danger">', '</small>'); ?>

                </div>

                <div class="mb-4">

                    <label class="form-label">Jenis Kategori</label>

                    <select name="jenis" class="form-select" required>

                        <option value="pemasukan"
                            <?= set_select('jenis', 'pemasukan', $kategori->jenis == 'pemasukan'); ?>>
                            Pemasukan
                        </option>

                        <option value="pengeluaran"
                            <?= set_select('jenis', 'pengeluaran', $kategori->jenis == 'pengeluaran'); ?>>
                            Pengeluaran
                        </option>

                    </select>

                    <?= form_error('jenis', '<small class="text-danger">', '</small>'); ?>

                </div>

                <div class="d-flex gap-2 flex-wrap">

                    <button type="submit" class="btn btn-save">
                        Simpan Perubahan
                    </button>

                    <a href="<?= site_url('kategori'); ?>" class="btn-cancel">
                        Batal
                    </a>

                </div>

            <?= form_close(); ?>

        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>