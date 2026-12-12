<?= $this->extend('auth/shell') ?>
<?= $this->section('form') ?>
<?php $form = session()->getFlashdata('form') ?? []; ?>
<p class="eyebrow form-eyebrow">KENALAN DULU, YUK</p>
<h2 id="form-title">Awal yang lebih mudah<span>.</span></h2>
<p class="form-description">Buat akun customer dan jadilah bagian dari ShopEase.</p>
<form method="post" action="<?= site_url('register') ?>" class="account-form">
    <?= csrf_field() ?>
    <div class="form-field"><label for="name" class="form-label">Nama lengkap</label><input class="form-control" id="name" name="name" autocomplete="name" minlength="3" maxlength="100" value="<?= esc($form['name'] ?? '', 'attr') ?>" placeholder="Nama yang ingin kami sapa" required></div>
    <div class="form-field"><label for="email" class="form-label">Alamat email</label><input class="form-control" id="email" name="email" type="email" autocomplete="email" maxlength="150" value="<?= esc($form['email'] ?? '', 'attr') ?>" placeholder="nama@email.com" required></div>
    <div class="form-field"><label for="password" class="form-label">Kata sandi</label><div class="password-field"><input class="form-control" id="password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" aria-describedby="password-help" placeholder="Buat kata sandi" required><button class="password-toggle" type="button" data-toggle-password="password" aria-controls="password" aria-pressed="false" hidden>Lihat</button></div><p id="password-help" class="field-hint">Minimal 8 karakter, maksimal 72 byte.</p></div>
    <div class="form-field"><label for="password_confirmation" class="form-label">Konfirmasi kata sandi</label><div class="password-field"><input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" maxlength="72" placeholder="Ketik ulang kata sandi" required><button class="password-toggle" type="button" data-toggle-password="password_confirmation" aria-controls="password_confirmation" aria-pressed="false" hidden>Lihat</button></div></div>
    <button class="btn btn-primary w-100 submit-button" type="submit">Buat akun ShopEase</button>
</form>
<p class="switch-form">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk di sini</a></p>
<?= $this->endSection() ?>
