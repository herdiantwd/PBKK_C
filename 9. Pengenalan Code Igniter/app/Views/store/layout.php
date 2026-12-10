<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Ruang Kerja — perlengkapan pilihan untuk meja dan hari yang lebih produktif.">
<title><?= esc($title) ?> | Ruang Kerja</title>
<link rel="icon" href="<?= base_url('assets/favicon.svg') ?>" type="image/svg+xml">
<link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head><body>
<a class="skip" href="#main">Lewati navigasi</a>
<div class="announcement">Sedikit lebih rapi, banyak lebih nyaman. <span>Gratis ongkir mulai Rp300.000</span></div>
<header class="header"><div class="container nav">
<a class="brand" href="<?= site_url('/') ?>" aria-label="Ruang Kerja, beranda"><span class="brand-icon" aria-hidden="true">r.</span>ruang<span>kerja</span><span class="brand-dot">.</span></a>
<nav aria-label="Navigasi utama"><a href="<?= site_url('/#koleksi') ?>" <?= $title === 'Koleksi' ? 'aria-current="page"' : '' ?>>Koleksi</a><a href="<?= site_url('/#tentang') ?>">Tentang kami</a><a class="cart-link" href="<?= site_url('keranjang') ?>"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M6 7h12l1 14H5L6 7Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg> Keranjang <span class="count"><?= $cart['count'] ?></span></a></nav>
</div></header>
<main id="main">
<?php if ($message = session()->getFlashdata('success')): ?><div class="container"><p class="notice success" role="status"><?= esc($message) ?></p></div><?php endif ?>
<?php if ($message = session()->getFlashdata('error')): ?><div class="container"><p class="notice error" role="alert"><?= esc($message) ?></p></div><?php endif ?>
<?= $this->renderSection('content') ?>
</main>
<footer id="tentang"><div class="container footer-grid"><div><a class="brand" href="<?= site_url('/') ?>">ruang<span>kerja</span>.</a><p>Hal-hal kecil untuk ruang yang lebih berarti.<br>Perlengkapan pilihan untuk menemani harimu.</p></div><div><strong>Dibuat untuk keseharianmu.</strong><p>Produk pilihan · Harga transparan · Belanja sederhana</p><span class="demo-label">Proyek pembelajaran · Checkout simulasi</span></div></div><div class="container footer-bottom"><span>© <?= date('Y') ?> Ruang Kerja</span><span>PBKK · Minggu 9 · CodeIgniter 4</span></div></footer>
</body></html>
