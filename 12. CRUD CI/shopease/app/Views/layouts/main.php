<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="ShopEase — pilihan perlengkapan untuk keseharian yang lebih mudah.">
    <title><?= esc($title) ?> | ShopEase</title>
    <link rel="icon" href="<?= base_url('assets/favicon.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/storefront.css') ?>">
</head>
<body>
<a href="#main" class="skip-link">Lewati navigasi</a>
<?= $this->include('partials/header') ?>
<main id="main"><?= $this->renderSection('content') ?></main>
<?= $this->include('partials/footer') ?>
</body>
</html>
