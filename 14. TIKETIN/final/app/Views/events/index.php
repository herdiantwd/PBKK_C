<?php
/**
 * Halaman daftar acara.
 *
 * Bagian:
 *   1. Hero
 *   2. Daftar acara (judul, filter, kartu, kondisi kosong)
 *   3. Cara kerja
 */

// Pilihan dropdown "Urutan": nilai => label
$sortOptions = [
    'date'    => 'Terdekat',
    'popular' => 'Populer',
    'newest'  => 'Terbaru',
];

// Isi bagian "Cara kerja": judul => deskripsi
$steps = [
    'Temukan acaramu'       => 'Pilih acara, kategori, dan jumlah tiket sesuai keinginanmu.',
    'Selesaikan pembayaran' => 'Kirim referensi transfer sebelum batas waktu, lalu tunggu verifikasi penyelenggara.',
    'Simpan e-ticket'       => 'Unduh PDF dan tunjukkan QR Code kepada petugas saat check-in.',
];
?>
<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<?php /* ===================== 1. HERO ===================== */ ?>
<section class="hero">
    <div class="container py-5">
        <div class="row align-items-center g-5">

            <div class="col-lg-7">
                <p class="eyebrow text-warning">SATU TIKET, BANYAK CERITA</p>
                <h1>
                    Momen seru<br>
                    dimulai <span class="text-warning">Di sini.</span>
                </h1>
                <p class="lead mt-4 text-white-50">
                    Dari konser favorit sampai workshop impian. Temukan acara, pilih tiketmu,
                    dan buat pengalaman baru bersama TIKETIN.
                </p>
                <a class="btn btn-warning mt-3" href="#events">Temukan acaramu</a>
            </div>

            <div class="col-lg-5">
                <div class="hero-pass">
                    <span class="small">YOUR NEXT EXPERIENCE</span>
                    <strong>GOOD TIMES.<br>GREAT STORIES.</strong>
                    <div class="border-top border-white border-opacity-25 mt-4 pt-3 d-flex justify-content-between">
                        <span>TIKETIN / ALL ACCESS</span>
                        <span>✦</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php /* ===================== 2. DAFTAR ACARA ===================== */ ?>
<div class="container py-5" id="events">

    <?php /* ---------- Judul ---------- */ ?>
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
        <div>
            <p class="eyebrow">JELAJAH PENGALAMAN BARU</p>
            <h2>Acara untuk setiap cerita.</h2>
        </div>
        <span class="text-secondary"><?= count($events) ?> acara ditemukan</span>
    </div>

    <?php /* ---------- Filter pencarian ---------- */ ?>
    <form class="card card-body mb-4" action="<?= site_url('events') ?>" method="get">
        <div class="row g-3 align-items-end">

            <div class="col-md-4">
                <label for="q" class="form-label">Cari acara</label>
                <input
                    class="form-control"
                    id="q"
                    name="q"
                    value="<?= esc($filters['q'], 'attr') ?>"
                    placeholder="Nama acara atau lokasi"
                >
            </div>

            <div class="col-md-2">
                <label for="category" class="form-label">Kategori</label>
                <select class="form-select" id="category" name="category">
                    <option value="">Semua kategori</option>
                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?= $category['id'] ?>"
                            <?= $filters['category'] === (string) $category['id'] ? 'selected' : '' ?>
                        >
                            <?= esc($category['category_name']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="col-md-2">
                <label for="city" class="form-label">Kota</label>
                <select class="form-select" id="city" name="city">
                    <option value="">Semua kota</option>
                    <?php foreach ($cities as $city): ?>
                        <option <?= $filters['city'] === $city['city'] ? 'selected' : '' ?>>
                            <?= esc($city['city']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="col-md-2">
                <label for="sort" class="form-label">Urutan</label>
                <select class="form-select" id="sort" name="sort">
                    <?php foreach ($sortOptions as $key => $label): ?>
                        <option value="<?= $key ?>" <?= $filters['sort'] === $key ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="col-md-2">
                <button class="btn btn-primary w-100">Cari acara</button>
            </div>

        </div>
    </form>

    <?php /* ---------- Kartu acara ---------- */ ?>
    <div class="row g-4">
        <?php foreach ($events as $i => $event): ?>
            <?php $eventUrl = site_url('events/' . $event['slug']); ?>

            <div class="col-md-6 col-lg-4">
                <article class="card event-card h-100 overflow-hidden">

                    <?php /* Poster, atau gambar pengganti jika belum ada poster */ ?>
                    <?php if ($event['poster']): ?>
                        <img
                            class="event-poster"
                            src="<?= site_url('posters/' . $event['poster']) ?>"
                            alt="Poster <?= esc($event['event_name'], 'attr') ?>"
                        >
                    <?php else: ?>
                        <div class="event-art art-<?= $i % 4 ?>">
                            <span>TIKETIN COLLECTION</span>
                            <strong><?= esc($event['event_name']) ?></strong>
                            <span><?= esc($event['city']) ?> / <?= date('Y', strtotime($event['event_date'])) ?></span>
                        </div>
                    <?php endif ?>

                    <div class="card-body d-flex flex-column">
                        <span class="small text-primary fw-semibold mb-2">
                            <?= esc($event['category_name']) ?>
                        </span>

                        <h3 class="h5">
                            <a href="<?= $eventUrl ?>"><?= esc($event['event_name']) ?></a>
                        </h3>

                        <p class="text-secondary small mb-1">
                            <?= date('d M Y', strtotime($event['event_date'])) ?>
                            · <?= substr($event['start_time'], 0, 5) ?> WIB
                        </p>
                        <p class="text-secondary small">
                            <?= esc($event['venue']) ?> · <?= esc($event['city']) ?>
                        </p>

                        <div class="mt-auto border-top pt-3 d-flex justify-content-between align-items-center">
                            <strong class="text-primary">
                                <?= $event['starting_price'] === null ? 'Belum tersedia' : rupiah($event['starting_price']) ?>
                            </strong>
                            <a class="btn btn-outline-primary btn-sm" href="<?= $eventUrl ?>">Lihat acara</a>
                        </div>
                    </div>

                </article>
            </div>
        <?php endforeach ?>
    </div>

    <?php /* ---------- Jika tidak ada hasil ---------- */ ?>
    <?php if (!$events): ?>
        <div class="empty-state">
            <h3>Belum ada acara yang cocok.</h3>
            <p>Coba kata kunci lain atau hapus filter.</p>
            <a class="btn btn-primary" href="<?= site_url('events') ?>">Reset pencarian</a>
        </div>
    <?php endif ?>

</div>

<?php /* ===================== 3. CARA KERJA ===================== */ ?>
<section class="container mb-5">
    <div class="card card-body p-4 p-md-5">
        <p class="eyebrow">DARI RENCANA JADI CERITA</p>
        <h2 class="mb-4">Tiket di tangan, tinggal berangkat.</h2>

        <div class="row g-4">
            <?php foreach ($steps as $title => $description): ?>
                <div class="col-md-4">
                    <h3 class="h5"><?= $title ?></h3>
                    <p class="text-secondary mb-0"><?= $description ?></p>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>