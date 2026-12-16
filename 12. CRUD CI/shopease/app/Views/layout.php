<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Akun ShopEase. Satu tempat untuk memulai pengalaman belanja yang lebih mudah.">
    <title><?= esc($title) ?> | ShopEase</title>
    <link rel="icon" href="<?= base_url('assets/favicon.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/employees.css') ?>">
    <script src="<?= base_url('assets/app.js') ?>" defer></script>
</head>
<body>
<a class="skip-link" href="#main">Lewati navigasi</a>
<header class="site-header"><div class="container d-flex align-items-center justify-content-between gap-3">
    <a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 7h14l1 14H4L5 7Z"/><path d="M8 9V6a4 4 0 0 1 8 0v3"/></svg></span>Shop<span>Ease</span><b>.</b></a>
    <span class="header-note">Hal baik dimulai dari sini.</span>
</div></header>
<main id="main"><?= $this->renderSection('content') ?></main>
<footer class="container site-footer"><span>© <?= date('Y') ?> ShopEase</span><span>Proyek pembelajaran · PBKK Minggu 12</span></footer>
</body>
</html>
