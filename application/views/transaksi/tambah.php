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
    <title>Tambah Transaksi - DAUNKU</title>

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

        .page-subtitle {
            color: #92968a;
            font-size: 12px;
            margin: 0;
            line-height: 1.7;
        }

        /* FORM CARD */
        .form-card {
            background: white;
            border: 1px solid #e9e9dd;
            border-radius: 18px;
            padding: 28px;
            max-width: 850px;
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
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #90AD2E;
            box-shadow: 0 0 0 0.15rem rgba(144,173,46,0.15);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 95px;
        }

        /* JENIS TRANSAKSI */
        .type-option {
            flex: 1;
            border: 1px solid #dce5d8;
            background: white;
            color: #777;
            border-radius: 10px;
            padding: 13px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.25s;
        }

        .type-option:hover {
            border-color: #90AD2E;
        }

        .type-option.active {
            background: #eaf2e5;
            border-color: #90AD2E;
            color: #315c25;
            box-shadow: 0 3px 9px rgba(49,92,37,0.08);
        }

        /* DROPDOWN KATEGORI */
        .category-dropdown {
            position: relative;
        }

        .category-toggle {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            border: 1px solid #dce5d8;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 12px;
            color: #777;
            text-align: left;
            transition: 0.2s;
        }

        .category-toggle:hover,
        .category-toggle:focus {
            outline: none;
            border-color: #90AD2E;
            box-shadow: 0 0 0 0.15rem rgba(144,173,46,0.15);
        }

        .category-menu {
            display: none;
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            width: 100%;
            background: white;
            border: 1px solid #dce5d8;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.09);
            z-index: 20;
            padding: 7px;
        }

        .category-menu.show {
            display: block;
        }

        .category-options {
            max-height: 220px;
            overflow-y: auto;
        }

        .category-options::-webkit-scrollbar {
            width: 5px;
        }

        .category-options::-webkit-scrollbar-thumb {
            background: #BDD3A7;
            border-radius: 10px;
        }

        .category-item {
            display: block;
            width: 100%;
            border: none;
            background: white;
            text-align: left;
            padding: 10px 12px;
            border-radius: 7px;
            font-size: 12px;
            color: #555;
            transition: 0.2s;
        }

        .category-item:hover {
            background: #eaf2e5;
            color: #315c25;
        }

        .category-add {
            border-top: 1px solid #eeeeee;
            padding: 9px 5px 2px;
            margin-top: 5px;
        }

        .category-add > button {
            border: none;
            background: none;
            color: #315c25;
            font-size: 11px;
            font-weight: 600;
            padding: 5px;
        }

        .category-add > button:hover {
            color: #90AD2E;
        }

        #formKategori {
            padding: 8px 5px;
        }

        /* TOMBOL */
        .btn-save {
            background: #123F1B;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px 22px;
            font-size: 12px;
            font-weight: 600;
            transition: 0.25s;
        }

        .btn-save:hover {
            background: #315c25;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(18,63,27,0.15);
        }

        .btn-save:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none;
        }

        .btn-cancel {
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

        .btn-cancel:hover {
            background: #dfe9d8;
            color: #123F1B;
        }

        .form-hint {
            color: #999e91;
            font-size: 10px;
            margin-top: 7px;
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
                font-size: 21px;
            }

            .form-card {
                padding: 20px;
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

        <a href="<?= site_url('transaksi/tambah'); ?>" class="menu-link active">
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
            <div class="topbar-title">Tambah Transaksi</div>

            <div class="topbar-user">
                <?= html_escape($nama); ?>
            </div>
        </div>

        <!-- JUDUL -->
        <div class="page-heading">
            <h3 class="page-title">Tambah Transaksi</h3>

            <p class="page-subtitle">
                Catat pemasukan dan pengeluaranmu dengan mudah.
            </p>
        </div>

        <!-- FORM -->
        <div class="form-card">

            <h5 class="form-card-title">Informasi Transaksi</h5>

            <p class="form-card-description">
                Isi detail transaksi agar catatan keuanganmu tetap teratur.
            </p>

            <form action="<?= site_url('transaksi/simpan'); ?>" method="post">

                <!-- JENIS TRANSAKSI -->
                <div class="mb-4">
                    <label class="form-label">Jenis Transaksi</label>

                    <div class="d-flex gap-3">

                        <button type="button"
                                class="type-option active"
                                id="btnPemasukan"
                                onclick="pilihJenis('pemasukan')">
                            Pemasukan
                        </button>

                        <button type="button"
                                class="type-option"
                                id="btnPengeluaran"
                                onclick="pilihJenis('pengeluaran')">
                            Pengeluaran
                        </button>

                    </div>

                    <input type="hidden"
                           name="jenis_transaksi"
                           id="jenis_transaksi"
                           value="pemasukan">
                </div>

                <!-- TANGGAL -->
                <div class="mb-4">
                    <label class="form-label">Tanggal</label>

                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="<?= date('Y-m-d'); ?>"
                           required>
                </div>

                <!-- KATEGORI -->
                <div class="mb-4">

                    <label class="form-label">Kategori</label>

                    <input type="hidden"
                           name="id_kategori"
                           id="id_kategori"
                           required>

                    <div class="category-dropdown">

                        <button type="button"
                                class="category-toggle"
                                id="categoryToggle"
                                onclick="toggleKategori()">

                            <span id="categoryLabel">Pilih kategori</span>
                            <span>⌄</span>

                        </button>

                        <div class="category-menu" id="categoryMenu">

                            <div class="category-options" id="categoryOptions">

                                <?php foreach ($kategori_pemasukan as $kat) : ?>
                                    <button type="button"
                                            class="category-item"
                                            data-id="<?= $kat->id_kategori; ?>"
                                            data-jenis="pemasukan"
                                            onclick="pilihKategori(this)">
                                        <?= html_escape($kat->nama_kategori); ?>
                                    </button>
                                <?php endforeach; ?>

                                <?php foreach ($kategori_pengeluaran as $kat) : ?>
                                    <button type="button"
                                            class="category-item"
                                            data-id="<?= $kat->id_kategori; ?>"
                                            data-jenis="pengeluaran"
                                            onclick="pilihKategori(this)"
                                            hidden>
                                        <?= html_escape($kat->nama_kategori); ?>
                                    </button>
                                <?php endforeach; ?>

                            </div>

                            <div class="category-add">

                                <button type="button" onclick="tampilkanFormKategori()">
                                    + Tambah kategori baru
                                </button>

                                <div id="formKategori" style="display:none;">

                                    <input type="text"
                                           id="namaKategoriBaru"
                                           class="form-control mb-2"
                                           placeholder="Nama kategori baru"
                                           maxlength="100">

                                    <button type="button"
                                            class="btn-save w-100"
                                            onclick="simpanKategoriBaru()">
                                        Simpan Kategori
                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- KETERANGAN -->
                <div class="mb-4">
                    <label class="form-label">Keterangan</label>

                    <textarea name="keterangan"
                              class="form-control"
                              rows="3"
                              placeholder="Contoh: Makan siang, uang saku, dan lainnya"
                              required></textarea>
                </div>

                <!-- NOMINAL -->
                <div class="mb-4">
                    <label class="form-label">Nominal (Rp)</label>

                    <input type="text"
                           id="nominal_tampil"
                           class="form-control"
                           placeholder="Contoh: 15.000"
                           inputmode="numeric"
                           autocomplete="off"
                           required>

                    <input type="hidden"
                           name="nominal"
                           id="nominal">

                    <div class="form-hint">
                        Masukkan angka saja. Pemisah ribuan akan ditampilkan otomatis.
                    </div>
                </div>

                <!-- TOMBOL -->
                <div class="d-flex gap-2 justify-content-end flex-wrap mt-4">

                    <a href="<?= site_url('dashboard'); ?>" class="btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-save">
                        Simpan Transaksi
                    </button>

                </div>

            </form>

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
        <div class="toast-message"><?= html_escape($pesan_error); ?></div>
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


// DROPDOWN KATEGORI
function toggleKategori() {
    document.getElementById('categoryMenu').classList.toggle('show');
}

function pilihKategori(item) {

    document.getElementById('id_kategori').value = item.dataset.id;

    document.getElementById('categoryLabel').textContent =
        item.textContent.trim();

    document.getElementById('categoryMenu').classList.remove('show');
}


// JENIS TRANSAKSI
function pilihJenis(jenis) {

    document.getElementById('jenis_transaksi').value = jenis;

    const btnPemasukan = document.getElementById('btnPemasukan');
    const btnPengeluaran = document.getElementById('btnPengeluaran');
    const kategori = document.querySelectorAll('.category-item');

    btnPemasukan.classList.toggle('active', jenis === 'pemasukan');
    btnPengeluaran.classList.toggle('active', jenis === 'pengeluaran');

    document.getElementById('id_kategori').value = '';
    document.getElementById('categoryLabel').textContent = 'Pilih kategori';

    kategori.forEach(function(item) {
        item.hidden = item.dataset.jenis !== jenis;
    });

    document.getElementById('categoryMenu').classList.remove('show');
    document.getElementById('formKategori').style.display = 'none';
}


// TAMBAH KATEGORI BARU
function tampilkanFormKategori() {
    document.getElementById('formKategori').style.display = 'block';
    document.getElementById('namaKategoriBaru').focus();
}

function simpanKategoriBaru() {

    const nama = document.getElementById('namaKategoriBaru').value.trim();
    const jenis = document.getElementById('jenis_transaksi').value;

    if (nama === '') {
        alert('Nama kategori tidak boleh kosong.');
        return;
    }

    const tombol = document.querySelector('#formKategori .btn-save');
    tombol.disabled = true;
    tombol.textContent = 'Menyimpan...';

    fetch("<?= site_url('transaksi/simpan_kategori'); ?>", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: new URLSearchParams({
            nama_kategori: nama,
            jenis: jenis
        })
    })
    .then(response => response.json())
    .then(data => {

        if (!data.status) {
            alert(data.pesan);
            return;
        }

        const item = document.createElement('button');
        item.type = 'button';
        item.className = 'category-item';
        item.dataset.id = data.id_kategori;
        item.dataset.jenis = jenis;
        item.textContent = data.nama_kategori;
        item.onclick = function() {
            pilihKategori(this);
        };

        document.getElementById('categoryOptions').appendChild(item);

        pilihKategori(item);

        document.getElementById('namaKategoriBaru').value = '';
        document.getElementById('formKategori').style.display = 'none';

        alert(data.pesan);

    })
    .catch(error => {
        alert('Terjadi kesalahan saat menyimpan kategori.');
        console.error(error);
    })
    .finally(() => {
        tombol.disabled = false;
        tombol.textContent = 'Simpan Kategori';
    });
}


// FORMAT NOMINAL RUPIAH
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


// Pastikan nominal terkirim sebagai angka murni
document.querySelector('form').addEventListener('submit', function() {
    nominalAsli.value = nominalTampil.value.replace(/\D/g, '');
});


// Tutup dropdown jika klik di luar area kategori
document.addEventListener('click', function(event) {
    const dropdown = document.querySelector('.category-dropdown');

    if (!dropdown.contains(event.target)) {
        document.getElementById('categoryMenu').classList.remove('show');
    }
});
</script>

</body>
</html>