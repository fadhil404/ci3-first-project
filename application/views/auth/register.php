<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun | Dapu Utsrah 5</title>
    
    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon/favicon.ico') ?>" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --warna-utama: #2E7D32; 
            --warna-aksen: #F9A825;
        }
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; }
        .login-section { min-height: 100vh; width: 100%; }
        
        /* KIRI: Gambar */
        .left-panel {
            /* Kita ganti gambar background sedikit agar beda dengan login, atau sama juga tidak apa-apa */
            background: linear-gradient(rgba(46, 125, 50, 0.9), rgba(46, 125, 50, 0.8)), url('https://img.freepik.com/free-photo/assortment-indonesian-food-top-view_23-2148932617.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            padding: 3rem;
        }

        /* KANAN: Form */
        .right-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #fff;
            padding: 2rem;
        }
        .login-card { width: 100%; max-width: 450px; }

        .form-control {
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid #ced4da;
            background-color: #f8f9fa;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: var(--warna-utama);
            box-shadow: 0 0 0 0.25rem rgba(46, 125, 50, 0.15);
        }
        .btn-utama {
            background-color: var(--warna-utama);
            color: white;
            padding: 12px;
            border-radius: 50px;
            font-weight: 600;
            width: 100%;
            border: none;
            transition: 0.3s;
        }
        .btn-utama:hover {
            background-color: #1B5E20;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 125, 50, 0.3);
        }
        a { color: var(--warna-utama); text-decoration: none; font-weight: 500; }
        a:hover { color: #1B5E20; text-decoration: underline; }
    </style>
</head>

<body>
    <div class="container-fluid g-0">
        <div class="row g-0 login-section">
            
            <div class="col-lg-6 d-none d-lg-flex left-panel">
                <div class="text-center">
                    <div class="mb-4"><i class="bi bi-person-plus-fill" style="font-size: 4rem;"></i></div>
                    <h2 class="fw-bold display-6 mb-3">Gabung Member<br>Dapu Utsrah 5</h2>
                    <p class="lead mb-4 opacity-75">
                        Dapatkan akses ke menu eksklusif, riwayat pesanan, dan kemudahan berbelanja oleh-oleh khas daerah.
                    </p>
                </div>
            </div>

            <div class="col-lg-6 right-panel">
                <div class="login-card">
                    <div class="mb-4 text-center text-lg-start">
                        <h3 class="fw-bold text-dark">Buat Akun Baru 🚀</h3>
                        <p class="text-muted small">Lengkapi data diri Anda untuk mendaftar.</p>
                    </div>

                    <form action="<?= base_url('auth/register_process') ?>" method="POST">
                        
                        <div class="mb-3">
                            <label class="form-label fw-medium small">Nama Lengkap</label>
                            <input type="text" class="form-control" name="nama" placeholder="Contoh: Budi Santoso" value="<?= set_value('nama') ?>" required>
                            <?= form_error('nama', '<small class="text-danger ps-2">', '</small>') ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium small">Alamat Email</label>
                            <input type="email" class="form-control" name="email" placeholder="nama@email.com" value="<?= set_value('email') ?>" required>
                            <?= form_error('email', '<small class="text-danger ps-2">', '</small>') ?>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium small">Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Minimal 3 karakter" required>
                            <?= form_error('password', '<small class="text-danger ps-2">', '</small>') ?>
                        </div>

                        <button type="submit" class="btn btn-utama mb-3">
                            Daftar Sekarang
                        </button>
                    </form>

                    <div class="text-center">
                        <p class="text-muted small">Sudah punya akun? <a href="<?= base_url('auth') ?>">Masuk disini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>