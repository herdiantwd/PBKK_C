<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="container employee-workspace">
    <aside class="workspace-nav" aria-label="Navigasi administrasi"><p class="eyebrow">RUANG ADMINISTRATOR</p><a class="workspace-link active" href="<?= site_url('admin/karyawan') ?>" aria-current="page"><span aria-hidden="true">▦</span> Data karyawan</a><a class="workspace-link" href="<?= site_url('akun') ?>">Akun saya</a><a class="workspace-link" href="<?= site_url('/') ?>">Beranda toko</a><div class="workspace-caption">ShopEase<br><span>Administrasi tim toko</span></div></aside>
    <section class="employee-main"><nav class="employee-breadcrumb" aria-label="Breadcrumb"><a href="<?= site_url('admin/karyawan') ?>">Administrasi</a><span>/</span><span><?= esc($title) ?></span></nav><?= $this->include('messages') ?><?= $this->renderSection('employeeContent') ?></section>
</div>
<?= $this->endSection() ?>
