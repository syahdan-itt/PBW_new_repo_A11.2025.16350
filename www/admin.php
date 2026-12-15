<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$pageInput = $_GET['page'] ?? 'dashboard';
$page = is_string($pageInput) && $pageInput === 'article' ? 'article' : 'dashboard';
$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$articleSection = '';

if ($page === 'article') {
    define('ADMIN_ARTICLE_INCLUDED', true);
    ob_start();
    require __DIR__ . '/article.php';
    $articleSection = ob_get_clean();
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $page === 'article' ? 'Kelola Article' : 'Dashboard' ?> - Daily Journal</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-body-tertiary">
<header class="sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php#hero">My Daily Journal</a>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#hero">Home</a>
                    </li>
                    <li class="nav-item">
                        <a
                            class="nav-link <?= $page === 'article' ? 'active' : '' ?>"
                            href="admin.php?page=article#article"
                            <?= $page === 'article' ? 'aria-current="page"' : '' ?>>Artikel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#gallery">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#schedule">Jadwal</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#profile">Profil</a>
                    </li>
                    <li class="nav-item">
                        <a
                            class="nav-link <?= $page === 'dashboard' ? 'active' : '' ?>"
                            href="admin.php"
                            <?= $page === 'dashboard' ? 'aria-current="page"' : '' ?>>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <span class="navbar-text">Halo, <?= $username ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-danger btn-sm" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main>
    <?php if ($page === 'article'): ?>
        <section id="article" class="container py-4">
            <?= $articleSection ?>
        </section>
    <?php else: ?>
        <section id="dashboard" class="container py-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <p class="text-danger text-uppercase fw-semibold mb-2">Dashboard</p>
                    <h1 class="h2">Selamat datang, <?= $username ?></h1>
                    <p class="text-secondary">Kelola konten Daily Journal dari halaman ini.</p>
                    <a class="btn btn-primary" href="admin.php?page=article#article">
                        <i class="bi bi-journal-text me-1" aria-hidden="true"></i>
                        Kelola Article
                    </a>
                    <a class="btn btn-outline-secondary" href="index.php">Lihat Website</a>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
</body>
</html>
