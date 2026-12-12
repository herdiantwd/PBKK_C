<?= $this->extend('auth/shell') ?>
<?= $this->section('form') ?>
<?php $form = session()->getFlashdata('form') ?? []; ?>
<p class="eyebrow form-eyebrow">SENANG MELIHATMU KEMBALI</p>
<h2 id="form-title">Selamat datang lagi<span>.</span></h2>
<p class="form-description">Masuk dan lanjutkan langkahmu bersama ShopEase.</p>
<form method="post" action="<?= site_url('login') ?>" class="account-form">
    <?= csrf_field() ?>
    <div class="form-field"><label for="email" class="form-label">Alamat email</label><input class="form-control" id="email" name="email" type="email" autocomplete="email" maxlength="150" value="<?= esc($form['email'] ?? '', 'attr') ?>" placeholder="nama@email.com" required></div>
    <div class="form-field"><label for="password" class="form-label">Kata sandi</label><div class="password-field"><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" maxlength="72" placeholder="Masukkan kata sandimu" required><button class="password-toggle" type="button" data-toggle-password="password" aria-controls="password" aria-pressed="false" hidden>Lihat</button></div></div>
    <button class="btn btn-primary w-100 submit-button" type="submit">Masuk ke akun</button>
</form>
<p class="switch-form">Baru di ShopEase? <a href="<?= site_url('register') ?>">Buat akun sekarang</a></p>
<?= $this->endSection() ?>
