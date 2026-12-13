<?php
$mode = isset($mode) ? $mode : 'login';
$is_register = ($mode === 'register');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAUNKU - <?= $is_register ? 'Daftar' : 'Login'; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #BDD3A7;
            padding: 25px;
        }

        .auth-container {
            width: 100%;
            max-width: 1050px;
            min-height: 650px;
            background: #fff;
            border-radius: 25px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 15px 45px rgba(18, 63, 27, 0.16);
        }

        .forms-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 50%;
            height: 100%;
            transition: transform .75s ease-in-out;
            z-index: 2;
        }

        .form-panel {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            padding: 55px 55px 35px;
            background: #fff;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
            transition: opacity .4s ease, transform .6s ease;
        }

        .login-form {
            opacity: 1;
            transform: translateX(0);
            pointer-events: auto;
        }

        .register-form {
            opacity: 0;
            transform: translateX(35px);
            pointer-events: none;
        }

        .auth-container.register-mode .forms-container {
            transform: translateX(100%);
        }

        .auth-container.register-mode .login-form {
            opacity: 0;
            transform: translateX(-35px);
            pointer-events: none;
        }

        .auth-container.register-mode .register-form {
            opacity: 1;
            transform: translateX(0);
            pointer-events: auto;
        }

        .brand {
            color: #123F1B;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .tagline {
            color: #82917e;
            font-size: 12px;
            margin-bottom: 30px;
        }

        .form-title {
            color: #123F1B;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-description {
            color: #888;
            font-size: 12px;
            margin-bottom: 25px;
        }

        .form-label {
            color: #315c25;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .form-control,
        .form-select {
            border: 1px solid #e2e9dc;
            background: #f9fbf6;
            border-radius: 10px;
            padding: 11px 13px;
            font-size: 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #90AD2E;
            box-shadow: 0 0 0 3px rgba(144, 173, 46, .13);
            background: #fff;
        }

        .btn-daunku {
            width: 100%;
            border: none;
            border-radius: 10px;
            padding: 12px;
            background: #123F1B;
            color: white;
            font-size: 13px;
            font-weight: 600;
            transition: .25s;
        }

        .btn-daunku:hover {
            background: #90AD2E;
            color: #123F1B;
        }

        .switch-text {
            color: #888;
            font-size: 12px;
            text-align: center;
            margin-top: 22px;
        }

        .switch-text a {
            color: #527b27;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .error-text {
            color: #dc3545;
            font-size: 12px;
        }

        /* PANEL HIJAU */
        .overlay-container {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            overflow: hidden;
            z-index: 5;
            transition: transform .75s ease-in-out;
        }

        .auth-container.register-mode .overlay-container {
            transform: translateX(-100%);
        }

        .overlay {
            position: relative;
            left: -100%;
            width: 200%;
            height: 100%;
            display: flex;
            background: #123F1B;
            color: white;
            transition: transform .75s ease-in-out;
        }

        .auth-container.register-mode .overlay {
            transform: translateX(50%);
        }

        .overlay-panel {
            width: 50%;
            height: 100%;
            padding: 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            background: linear-gradient(145deg, #123F1B, #245c2c);
        }

        .overlay-panel h2 {
            font-size: 29px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .overlay-panel p {
            color: #d4e2cb;
            font-size: 13px;
            line-height: 1.9;
            max-width: 330px;
            margin-bottom: 28px;
        }

        .overlay-brand {
            color: #BDD3A7;
            font-size: 38px;
            font-weight: 700;
            margin-bottom: 35px;
        }

        .btn-outline-light {
            border: 1px solid #BDD3A7;
            color: white;
            border-radius: 10px;
            padding: 10px 35px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-outline-light:hover {
            background: #BDD3A7;
            color: #123F1B;
        }

        .overlay-right {
            transform: translateX(0);
        }

        .overlay-left {
            transform: translateX(0);
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            body {
                padding: 12px;
                align-items: flex-start;
            }

            .auth-container {
                min-height: 850px;
                margin: 10px 0;
                border-radius: 18px;
            }

            .forms-container {
                width: 100%;
                height: 100%;
                top: 0;
                left: 0;
                padding-top: 170px;
                transition: none;
            }

            .auth-container.register-mode .forms-container {
                transform: none;
            }

            .form-panel {
                padding: 25px 25px 30px;
                justify-content: flex-start;
            }

            .overlay-container {
                width: 100%;
                height: 150px;
                left: 0;
                top: 0;
                transition: none;
            }

            .auth-container.register-mode .overlay-container {
                transform: none;
            }

            .overlay {
                width: 100%;
                height: 100%;
                left: 0;
                transition: none;
            }

            .auth-container.register-mode .overlay {
                transform: none;
            }

            .overlay-panel {
                width: 100%;
                min-width: 100%;
                padding: 15px;
            }

            .overlay-panel h2 {
                font-size: 19px;
                margin-bottom: 5px;
            }

            .overlay-panel p {
                font-size: 10px;
                margin-bottom: 10px;
                line-height: 1.5;
            }

            .overlay-brand {
                font-size: 22px;
                margin-bottom: 5px;
            }

            .btn-outline-light {
                padding: 6px 25px;
                font-size: 11px;
            }

            .register-form {
                padding-bottom: 20px;
            }

            .form-title {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="auth-container <?= $is_register ? 'register-mode' : ''; ?>" id="authContainer">

    <!-- FORM LOGIN DAN REGISTRASI -->
    <div class="forms-container">

        <!-- LOGIN -->
        <div class="form-panel login-form">

            <div class="brand">DAUNKU</div>
            <div class="tagline">Atur Uangmu, Kelola Masa Depanmu.</div>

            <h3 class="form-title">Selamat Datang!</h3>
            <p class="form-description">Login untuk mengelola keuanganmu.</p>

            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success small">
                    <?= $this->session->flashdata('success'); ?>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger small">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <?= validation_errors('<div class="alert alert-danger small">', '</div>'); ?>

            <?= form_open('auth/login'); ?>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        value="<?= html_escape(set_value('username')); ?>"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required>
                </div>

                <button type="submit" class="btn-daunku">
                    Masuk ke DAUNKU
                </button>

            <?= form_close(); ?>

        </div>


        <!-- REGISTRASI -->
        <div class="form-panel register-form">

            <div class="brand">DAUNKU</div>
            <div class="tagline">Atur Uangmu, Kelola Masa Depanmu.</div>

            <h3 class="form-title">Buat Akun Baru</h3>
            <p class="form-description">Lengkapi data diri untuk mulai menggunakan DAUNKU.</p>

            <?= validation_errors('<div class="alert alert-danger small">', '</div>'); ?>

            <?= form_open('auth/register'); ?>

                <div class="mb-2">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap"
                        class="form-control"
                        placeholder="Masukkan nama lengkap"
                        value="<?= html_escape(set_value('nama_lengkap')); ?>"
                        required>
                </div>

                <div class="mb-2">
                    <label class="form-label">Username</label>
                    <input type="text" name="username"
                        class="form-control"
                        placeholder="Buat username"
                        value="<?= html_escape(set_value('username')); ?>"
                        required>
                </div>

                <div class="mb-2">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                        class="form-control"
                        placeholder="Minimal 6 karakter"
                        required>
                </div>

                <div class="mb-2">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="konfirmasi_password"
                        class="form-control"
                        placeholder="Ulangi password"
                        required>
                </div>

                <div class="row">
                    <div class="col-6 mb-2">
                        <label class="form-label">Umur</label>
                        <input type="number" name="umur"
                            class="form-control"
                            placeholder="Umur"
                            value="<?= html_escape(set_value('umur')); ?>"
                            required>
                    </div>

                    <div class="col-6 mb-2">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="">Pilih</option>
                            <option value="Laki-laki" <?= set_select('jenis_kelamin', 'Laki-laki'); ?>>Laki-laki</option>
                            <option value="Perempuan" <?= set_select('jenis_kelamin', 'Perempuan'); ?>>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Universitas (Opsional)</label>
                    <input type="text" name="universitas"
                        class="form-control"
                        placeholder="Nama universitas"
                        value="<?= html_escape(set_value('universitas')); ?>">
                </div>

                <button type="submit" class="btn-daunku">
                    Daftar Sekarang
                </button>

            <?= form_close(); ?>

            <div class="switch-text">
                Sudah punya akun?
                <a href="<?= site_url('auth/login'); ?>">Login di sini</a>
            </div>

        </div>

    </div>


    <!-- PANEL SLIDING -->
    <div class="overlay-container">
        <div class="overlay">

            <div class="overlay-panel overlay-left">
                <div class="overlay-brand">DAUNKU</div>
                <h2>Sudah Punya Akun?</h2>
                <p>
                    Selamat datang kembali! Login dan lanjutkan perjalanan
                    mengelola keuanganmu bersama DAUNKU.
                </p>
                <button class="btn btn-outline-light"
                    type="button" onclick="showLogin()">
                    Login
                </button>
            </div>

            <div class="overlay-panel overlay-right">
                <div class="overlay-brand">DAUNKU</div>
                <h2>Halo, Teman DAUNKU!</h2>
                <p>
                    Belum punya akun? Yuk, mulai catat pemasukan dan
                    pengeluaranmu agar keuangan lebih teratur.
                </p>
                <button class="btn btn-outline-light"
                    type="button" onclick="showRegister()">
                    Daftar Sekarang
                </button>
            </div>

        </div>
    </div>

</div>


<script>
    const authContainer = document.getElementById('authContainer');

    function showRegister() {
        authContainer.classList.add('register-mode');
    }

    function showLogin() {
        authContainer.classList.remove('register-mode');
    }
</script>

</body>
</html>