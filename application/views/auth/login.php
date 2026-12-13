<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DAUNKU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7ef;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .login-container {
            max-width: 430px;
            width: 100%;
            margin: auto;
            padding: 35px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.07);
        }

        .brand {
            color: #3d7548;
            font-weight: bold;
            font-size: 32px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
        }

        .form-label {
            font-weight: 600;
            color: #444;
        }

        .form-control {
            padding: 12px;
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
    </style>
</head>

<body>

<div class="container">
    <div class="login-container">

        <div class="text-center mb-4">
            <div class="brand">🌱 DAUNKU</div>
            <p class="subtitle">Atur Uangmu, Kelola Masa Depanmu.</p>
            <h4 class="mt-4">Selamat Datang!</h4>
            <p class="text-muted">Login untuk mengelola keuanganmu.</p>
        </div>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <?php echo $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?php echo $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

        <?php echo form_open('auth/login'); ?>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username"
                    class="form-control"
                    placeholder="Masukkan username"
                    value="<?php echo set_value('username'); ?>">
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                    class="form-control"
                    placeholder="Masukkan password">
            </div>

            <button type="submit" class="btn btn-daunku w-100">
                Login
            </button>

        <?php echo form_close(); ?>

    </div>
</div>

</body>
</html>