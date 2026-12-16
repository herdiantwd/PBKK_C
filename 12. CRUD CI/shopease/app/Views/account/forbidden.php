<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="container account-page"><section class="account-card forbidden-card"><span class="error-code">403</span><p class="eyebrow">AKSES TERBATAS</p><h1>Halaman ini punya peran khusus<span>.</span></h1><p>Akunmu tidak memiliki izin untuk membuka halaman ini.</p><a href="<?= site_url('akun') ?>" class="btn btn-primary">Kembali ke akun</a></section></div>
<?= $this->endSection() ?>
