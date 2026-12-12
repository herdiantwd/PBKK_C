<div class="announcement">Pilihan kecil, kenyamanan setiap hari. <span>Kenali ShopEase.</span></div>
<header class="site-header"><div class="container header-inner">
    <a class="brand" href="<?= site_url('/') ?>" aria-label="ShopEase, beranda"><img src="<?= base_url('assets/favicon.svg') ?>" width="35" height="35" alt="">Shop<span>Ease</span><b>.</b></a>
    <nav aria-label="Navigasi utama"><a href="<?= site_url('/') ?>" <?= $nav === 'home' ? 'aria-current="page"' : '' ?>>Beranda</a><a href="<?= site_url('/#kategori') ?>">Kategori</a><a href="<?= site_url('tentang') ?>" <?= $nav === 'about' ? 'aria-current="page"' : '' ?>>Tentang</a></nav>
    <a href="<?= site_url('/#produk') ?>" class="header-cta">Jelajahi pilihan</a>
</div></header>
