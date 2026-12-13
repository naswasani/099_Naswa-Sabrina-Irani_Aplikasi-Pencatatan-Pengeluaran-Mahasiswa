<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori - DAUNKU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #123F1B;
            margin: 0;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
            padding: 20px;
        }

        .sidebar {
            width: 245px;
            flex-shrink: 0;
            background-color: #123F1B;
            color: white;
            padding: 30px 0;
        }

        .logo {
            font-size: 25px;
            font-weight: 700;
            padding: 0 25px;
            margin-bottom: 45px;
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
            border-radius: 12px 0 0 12px;
        }

        .menu-link:hover {
            background-color: rgba(255,255,255,0.12);
            color: white;
        }

        .menu-link.active {
            background-color: white;
            color: #123F1B;
            font-weight: 600;
            border-radius: 12px 25px 25px 12px;
            margin-right: -18px;
            position: relative;
            z-index: 2;
        }

        .logout-link {
            display: block;
            margin: 35px 18px 0;
            padding: 14px 25px;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            background-color: white;
            border-radius: 22px;
            padding: 35px;
        }

        .form-card {
            max-width: 650px;
            background: #ffffff;
            border: 1px solid #eeeeee;
            border-radius: 16px;
            padding: 28px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 500;
            color: #315c25;
        }

        .form-control, .form-select {
            padding: 12px;
            border-radius: 9px;
        }

        .btn-save {
            background-color: #123F1B;
            color: white;
            padding: 11px 22px;
        }

        .btn-save:hover {
            background-color: #90AD2E;
            color: #123F1B;
        }

        @media (max-width: 768px) {
            .wrapper {
                display: block;
                padding: 10px;
            }

            .sidebar {
                width: 100%;
                border-radius: 15px;
                padding: 20px 0;
            }

            .menu-link {
                margin: 3px 15px;
                border-radius: 10px;
            }

            .menu-link.active {
                margin-right: 15px;
            }

            .main-content {
                margin-top: 10px;
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">DAUNKU</div>

        <div class="menu-title">
            <small style="color: #BDD3A7;">MENU UTAMA</small>
        </div>

        <a href="<?= site_url('dashboard'); ?>" class="menu-link">Beranda</a>
        <a href="<?= site_url('transaksi/pemasukan'); ?>" class="menu-link">Pemasukan</a>
        <a href="<?= site_url('transaksi/pengeluaran'); ?>" class="menu-link">Pengeluaran</a>
        <a href="<?= site_url('transaksi'); ?>" class="menu-link">Riwayat Transaksi</a>
        <a href="<?= site_url('kategori'); ?>" class="menu-link active">Kelola Kategori</a>

        <a href="<?= site_url('auth/logout'); ?>"
           class="logout-link"
           onclick="return confirm('Apakah kamu yakin ingin keluar dari DAUNKU?')">
            Keluar
        </a>

    </aside>


    <!-- KONTEN -->
    <main class="main-content">

        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
            <span class="text-muted small">Kelola Kategori / Tambah</span>

            <span class="fw-semibold small" style="color: #123F1B;">
                <?= html_escape($this->session->userdata('nama_lengkap')); ?>
            </span>
        </div>

        <h3 class="fw-bold mb-2" style="color: #123F1B;">
            Tambah Kategori
        </h3>

        <p class="text-muted small mb-4">
            Buat kategori baru untuk mencatat keuanganmu.
        </p>

        <div class="form-card">

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
            <?= $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
            <?= $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

            <?= form_open('kategori/tambah'); ?>

                <div class="mb-4">
                    <label class="form-label">Nama Kategori</label>

                    <input type="text"
                           name="nama_kategori"
                           class="form-control"
                           placeholder="Contoh: Freelance"
                           value="<?= html_escape(set_value('nama_kategori')); ?>"
                           maxlength="100"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Jenis Kategori</label>

                    <select name="jenis" class="form-select" required>
                        <option value="">Pilih jenis kategori</option>

                        <option value="pemasukan"
                            <?= set_select('jenis', 'pemasukan'); ?>>
                            Pemasukan
                        </option>

                        <option value="pengeluaran"
                            <?= set_select('jenis', 'pengeluaran'); ?>>
                            Pengeluaran
                        </option>
                    </select>
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-save">
                        Simpan Kategori
                    </button>

                    <a href="<?= site_url('kategori'); ?>"
                       class="btn btn-light border">
                        Batal
                    </a>

                </div>

            <?= form_close(); ?>

        </div>

    </main>

</div>

</body>
</html>