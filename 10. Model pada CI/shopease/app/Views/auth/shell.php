<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="container auth-layout">
    <aside class="auth-story">
        <div><p class="eyebrow">SEDERHANA. PERSONAL. SHOPEASE.</p><h1>Temukan hal baik.<br><span>Mulai dari akunmu.</span></h1><p class="story-description">Satu langkah kecil untuk pengalaman<br>belanja yang lebih mudah.</p></div>
        <img class="shopping-art" src="<?= base_url('assets/shopping.svg') ?>" alt="Ilustrasi tas belanja oranye, kotak paket, dan tanaman" width="540" height="330">
        <div class="story-caption"><span class="caption-icon" aria-hidden="true">✦</span><div><strong>Ruang untuk kebutuhanmu.</strong><p>Akun personal, pengalaman yang lebih nyaman.</p></div></div>
    </aside>
    <section class="auth-panel" aria-labelledby="form-title">
        <nav class="auth-tabs" aria-label="Pilihan akun"><a href="<?= site_url('login') ?>" <?= $mode === 'login' ? 'aria-current="page"' : '' ?>>Masuk</a><a href="<?= site_url('register') ?>" <?= $mode === 'register' ? 'aria-current="page"' : '' ?>>Daftar akun</a></nav>
        <?= $this->include('messages') ?>
        <?= $this->renderSection('form') ?>
        <div class="auth-security"><svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V6a4 4 0 0 1 8 0v4m-4 5v2"/></svg> Kata sandimu disimpan dalam bentuk hash.</div>
    </section>
</div>
<?= $this->endSection() ?>
