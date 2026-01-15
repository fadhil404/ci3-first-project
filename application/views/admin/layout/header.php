<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? 'Dashboard' ?> | Admin Dapu Utsrah</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --warna-utama: #144217; /* Hijau Dapu Utsrah */
            --warna-hover: #0f3311;
            --sidebar-width: 260px;
        }

        body { font-family: 'Poppins', sans-serif; background-color: #f3f4f6; }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--warna-utama);
            color: white;
            transition: all 0.3s;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .sidebar-brand {
            padding: 20px;
            font-size: 1.2rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-menu { padding: 20px 10px; }
        
        .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            font-size: 0.95rem;
        }
        .nav-link:hover, .nav-link.active {
            background-color: rgba(255,255,255,0.15);
            color: white;
        }
        .nav-link i { font-size: 1.1rem; }

        /* CONTENT */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: all 0.3s;
        }

        /* NAVBAR ATAS */
        .top-navbar {
            background: white;
            padding: 15px 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* CARD STATS */
        .card-stat {
            border: none;
            border-radius: 12px;
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.03);
            transition: 0.3s;
        }
        .card-stat:hover { transform: translateY(-5px); }
        .icon-box {
            width: 50px; height: 50px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }

        /* Responsive Mobile */
        @media (max-width: 768px) {
            .sidebar { margin-left: calc(-1 * var(--sidebar-width)); }
            .sidebar.active { margin-left: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-shop-window"></i> Dapu Utsrah 5
        </div>
        <div class="sidebar-menu">
            <nav class="nav flex-column">
                <small class="text-white text-opacity-50 text-uppercase mb-2 ps-3" style="font-size: 0.7rem;">Menu Utama</small>
                
                <a class="nav-link <?= ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == '') ? 'active' : '' ?>" href="<?= base_url('admin') ?>">
                    <i class="bi bi-grid-fill"></i> Dashboard
                </a>
                
                <a class="nav-link <?= ($this->uri->segment(1) == 'pesanan') ? 'active' : '' ?>" href="<?= base_url('pesanan') ?>">
                    <i class="bi bi-receipt"></i> Pesanan Masuk
                    <span class="badge bg-warning text-dark ms-auto">New</span>
                </a>

                <small class="text-white text-opacity-50 text-uppercase mt-4 mb-2 ps-3" style="font-size: 0.7rem;">Kelola Toko</small>
                
                <a class="nav-link <?= ($this->uri->segment(1) == 'produk') ? 'active' : '' ?>" href="<?= base_url('produk') ?>">
                    <i class="bi bi-box-seam-fill"></i> Data Produk
                </a>
                
                <a class="nav-link <?= ($this->uri->segment(1) == 'kategori') ? 'active' : '' ?>" href="<?= base_url('kategori') ?>">
                    <i class="bi bi-tags-fill"></i> Kategori
                </a>

                <small class="text-white text-opacity-50 text-uppercase mt-4 mb-2 ps-3" style="font-size: 0.7rem;">Lainnya</small>
                
                <a class="nav-link <?= ($this->uri->segment(1) == 'settings') ? 'active' : '' ?>" href="<?= base_url('settings') ?>">
                    <i class="bi bi-gear-fill"></i> Pengaturan
                </a>

                <a class="nav-link <?= ($this->uri->segment(1) == 'banner') ? 'active' : '' ?>" href="<?= base_url('banner') ?>">
                    <i class="bi bi-images"></i> Kelola Banner
                </a>
                
                
            </nav>
        </div>
    </div>

    <div class="main-content">
        
        <nav class="top-navbar">
            <div class="d-flex align-items-center">
                <button class="btn btn-outline-secondary d-md-none me-3" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="m-0 fw-bold text-dark"><?= $title ?></h5>
            </div>
            
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                        A
                    </div>
                    <span class="fw-medium small d-none d-md-block">Administrator</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                    <li><a class="dropdown-item" href="#">Profil Saya</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>">Logout</a></li>
                </ul>
            </div>
        </nav>
