<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Pelanggan | Dapu Utsrah 5</title>
    
    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon/favicon.ico') ?>" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --warna-utama: #2E7D32; /* Hijau Dapu Utsrah */
            --warna-aksen: #F9A825; /* Kuning Emas */
        }
        
        body { 
            font-family: 'Poppins', sans-serif; 
            overflow-x: hidden;
        }

        /* Layout Split Screen */
        .login-section {
            min-height: 100vh;
            width: 100%;
        }

        /* Sisi Kiri (Gambar & Konten) */
        .left-panel {
            background: linear-gradient(rgba(46, 125, 50, 0.85), rgba(46, 125, 50, 0.7)), url('https://img.freepik.com/free-photo/bakpia-pathok-indonesian-traditional-snack-dessert_1150-38437.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            padding: 3rem;
        }

        /* Sisi Kanan (Form) */
        .right-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #fff;
            padding: 2rem;
        }

        .login-card {
            width: 100%;
            max-width: 450px;
        }

        /* Styling Form */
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

        .brand-logo {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--warna-utama);
            letter-spacing: -1px;
        }
    </style>
</head>

<body>

    <div class="container-fluid g-0">
        <div class="row g-0 login-section">
            
            <div class="col-lg-6 d-none d-lg-flex left-panel">
                <div class="text-center">
                    <div class="mb-4">
                        <i class="bi bi-shop-window" style="font-size: 4rem;"></i>
                    </div>
                    <h2 class="fw-bold display-5 mb-3">Selamat Datang di<br>Dapu Utsrah 5</h2>
                    <p class="lead mb-4 opacity-75">
                        Pusat oleh-oleh khas daerah terlengkap dengan cita rasa otentik. <br>
                        Bakpia hangat, kue tradisional, dan camilan nikmat.
                    </p>
                    
                    <div class="d-flex gap-3 justify-content-center mt-4">
                        <div class="d-flex align-items-center bg-white bg-opacity-10 px-3 py-2 rounded-pill">
                            <i class="bi bi-patch-check-fill text-warning me-2"></i> Halal
                        </div>
                        <div class="d-flex align-items-center bg-white bg-opacity-10 px-3 py-2 rounded-pill">
                            <i class="bi bi-star-fill text-warning me-2"></i> Higienis
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 right-panel">
                <div class="login-card">
                    <div class="text-center mb-4 d-lg-none">
                        <h3 class="brand-logo">Dapu Utsrah 5</h3>
                    </div>

                    <div class="mb-4">
                        <h3 class="fw-bold text-dark">Login Pelanggan 👋</h3>
                        <p class="text-muted">Masukan email dan password untuk mulai berbelanja.</p>
                    </div>

                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <div><?= $this->session->flashdata('error'); ?></div>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('auth/login_process') ?>" method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label fw-medium small">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted ps-3"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control border-start-0 ps-2" id="email" name="email" placeholder="nama@email.com" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label fw-medium small">Password</label>
                                </div>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted ps-3"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control border-start-0 ps-2" id="password" name="password" placeholder="Masukan password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-utama mb-3">
                            Masuk Sekarang <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </form>
                    <div class="text-center mb-4">
                        <a href="<?= base_url('auth/register') ?>">Daftar Sekarang</a>
                    </div>

                    <hr class="my-4 opacity-10">

                    <div class="text-center">
                        <a href="<?= base_url() ?>" class="btn btn-outline-secondary rounded-pill px-4 btn-sm">
                            <i class="bi bi-house-door me-1"></i> Kembali ke Beranda
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>