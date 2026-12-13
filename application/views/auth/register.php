<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - DAUNKU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7ef;
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        .register-container {
            max-width: 550px;
            margin: 45px auto;
            padding: 35px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.07);
        }

        .brand {
            color: #3d7548;
            font-weight: bold;
            font-size: 30px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
        }

        .form-label {
            font-weight: 600;
            color: #444;
        }

        .form-control, .form-select {
            padding: 11px;
            border-radius: 9px;
        }

        .btn-daunku {
            background: #477b50;
            color: white;
            padding: 12px;
            border-radius: 9px;
            font-weight: bold;
        }

        .btn-daunku:hover {
            background: #35633e;
            color: white;
        }

        .error-text {
            color: #dc3545;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="register-container">

        <div class="text-center mb-4">
            <div class="brand">🌱 DAUNKU</div>
            <p class="subtitle">Atur Uangmu, Kelola Masa Depanmu.</p>
            <h4 class="mt-4">Buat Akun Baru</h4>
            <p class="text-muted">Lengkapi data diri untuk mulai menggunakan DAUNKU.</p>
        </div>

        <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

        <?php echo form_open('auth/register'); ?>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap"
                    class="form-control"
                    placeholder="Masukkan nama lengkap"
                    value="<?php echo set_value('nama_lengkap'); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username"
                    class="form-control"
                    placeholder="Buat username"
                    value="<?php echo set_value('username'); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                    class="form-control"
                    placeholder="Minimal 6 karakter">
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="konfirmasi_password"
                    class="form-control"
                    placeholder="Ulangi password">
            </div>

            <div class="mb-3">
                <label class="form-label">Umur</label>
                <input type="number" name="umur"
                    class="form-control"
                    placeholder="Masukkan umur"
                    value="<?php echo set_value('umur'); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select">
                    <option value="">Pilih jenis kelamin</option>
                    <option value="Laki-laki"
                        <?php echo set_select('jenis_kelamin', 'Laki-laki'); ?>>
                        Laki-laki
                    </option>
                    <option value="Perempuan"
                        <?php echo set_select('jenis_kelamin', 'Perempuan'); ?>>
                        Perempuan
                    </option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">Universitas (Opsional)</label>
                <input type="text" name="universitas"
                    class="form-control"
                    placeholder="Nama universitas"
                    value="<?php echo set_value('universitas'); ?>">
            </div>

            <button type="submit" class="btn btn-daunku w-100">
                Daftar Sekarang
            </button>

        <?php echo form_close(); ?>

        <div class="text-center mt-4">
            <span class="text-muted">Sudah punya akun?</span>
            <a href="<?php echo site_url('auth/login'); ?>"
                class="text-success fw-bold text-decoration-none">
                Login di sini
            </a>
        </div>

    </div>
</div>

</body>
</html>