<?php
if (!isset($page_title)) {
    $page_title = "Seleksi Lokasi Kuliner — Sekitar Kawasan Kampus";
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-page: #FAF7F2;
            --bg-card: #FFFFFF;
            --bg-soft: #F3EDE2;
            --border-subtle: #E6DFD3;
            --text-main: #1F1A17;
            --text-muted: #6E655F;
            --accent: #C25934;
            --accent-hover: #A84826;
            --sage: #2E6F40;
            --sage-soft: #EAF4EC;
            --amber: #B97A17;
            --amber-soft: #FDF5E6;
            --crimson: #A63A3A;
            --crimson-soft: #FBEAEA;
        }

        body {
            background-color: var(--bg-page);
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar-editorial {
            background-color: var(--bg-card);
            border-bottom: 1px solid var(--border-subtle);
            padding: 0.85rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--text-main) !important;
            font-size: 1.02rem;
            letter-spacing: -0.2px;
            white-space: nowrap;
        }

        .brand-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: var(--accent);
            margin-right: 8px;
        }

        .nav-link {
            color: var(--text-muted) !important;
            font-weight: 500;
            font-size: 0.89rem;
            padding: 0.45rem 0.72rem !important;
            border-radius: 8px;
            white-space: nowrap;
            transition: all 0.15s ease;
        }

        .nav-link:hover {
            color: var(--text-main) !important;
            background-color: var(--bg-soft);
        }

        .nav-link.active {
            color: var(--accent) !important;
            background-color: #FDF1EC;
            font-weight: 600;
        }

        .card-editorial {
            background-color: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(31, 26, 23, 0.03);
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--text-main);
            margin-bottom: 0.4rem;
        }

        .form-control, .form-select {
            border: 1px solid #DCD3C4;
            border-radius: 10px;
            padding: 0.62rem 0.85rem;
            font-size: 0.92rem;
            color: var(--text-main);
            background-color: #FFFDFB;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(194, 89, 52, 0.14);
            background-color: #FFFFFF;
        }

        .btn-terracotta {
            background-color: var(--accent);
            color: #FFFFFF;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            padding: 0.68rem 1.25rem;
            transition: background-color 0.15s ease;
        }

        .btn-terracotta:hover, .btn-terracotta:focus {
            background-color: var(--accent-hover);
            color: #FFFFFF;
        }

        .btn-outline-editorial {
            border: 1px solid #D5CBB9;
            color: var(--text-main);
            background-color: #FFFFFF;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.88rem;
            padding: 0.48rem 0.95rem;
            white-space: nowrap;
        }

        .btn-outline-editorial:hover {
            background-color: var(--bg-soft);
            border-color: #C4B7A1;
            color: var(--text-main);
        }

        .status-pill {
            display: inline-block;
            padding: 0.32rem 0.78rem;
            border-radius: 999px;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .status-layak { background-color: var(--sage-soft); color: var(--sage); }
        .status-pertimbangkan { background-color: var(--amber-soft); color: var(--amber); }
        .status-hindari { background-color: var(--crimson-soft); color: var(--crimson); }

        .table-editorial thead th {
            background-color: var(--bg-soft);
            color: var(--text-main);
            font-weight: 600;
            font-size: 0.82rem;
            border-bottom: 1px solid var(--border-subtle);
            white-space: nowrap;
        }

        .table-editorial td {
            border-color: #EFEAE1;
            vertical-align: middle;
        }

        main { flex: 1; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-editorial sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <span class="brand-dot"></span>Lokakarya Kuliner Kampus
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1 ms-lg-2">
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>" href="index.php">
                        Seleksi Lokasi
                    </a>
                </li>
                <?php if (is_logged_in()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'riwayat.php' ? 'active' : '' ?>" href="riwayat.php">
                            Riwayat Analisis
                        </a>
                    </li>
                    <?php if (is_admin()): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $current_page === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">
                                Data Survei (60+)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $current_page === 'lokasi.php' ? 'active' : '' ?>" href="lokasi.php">
                                Kelola Lokasi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $current_page === 'kriteria.php' ? 'active' : '' ?>" href="kriteria.php">
                                Kriteria &amp; Bobot
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $current_page === 'kelola_akun.php' ? 'active' : '' ?>" href="kelola_akun.php">
                                Kelola Akun
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if (is_logged_in()): ?>
                    <span class="small px-3 py-1 rounded-pill" style="background-color: var(--bg-soft); color: var(--text-main); white-space: nowrap;">
                        <i class="bi bi-person me-1"></i><?= e($_SESSION['nama_lengkap']) ?>
                        <?= is_admin() ? '<strong>(Admin)</strong>' : '' ?>
                    </span>
                    <a href="logout.php" class="btn btn-outline-editorial btn-sm">Keluar</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-editorial">Masuk / Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<main class="container py-4 py-md-5">