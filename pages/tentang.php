<?php
$nama     = "M. Cholil";
$prodi    = "Teknik Informatika";
$semester = "Semester 3";
$inisial  = "MC";
?>
<link rel="stylesheet" href="pages/bootstrap/css/bootstrap.min.css">

<section class="p-4 p-md-5 mb-4 rounded-4 text-white shadow"
    style="background: linear-gradient(135deg, var(--primary, #1e3a8a) 0%, #0f172a 100%);">
    <div class="col-lg-8">
        <span class="badge rounded-pill bg-light bg-opacity-25 text-white text-uppercase mb-3 px-3 py-2">
            Profil Mahasiswa
        </span>

        <h1 class="fw-bold display-6 mb-2">
            Tentang Saya
        </h1>

        <p class="lead text-light mb-0">
            Ingin mengetahui lebih detail tentang saya 
        </p>
    </div>
</section>

<section class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 p-md-5 text-center">
        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold fs-3 mb-4 shadow-sm"
            style="width: 92px; height: 92px;">
            <?= htmlspecialchars($inisial, ENT_QUOTES, 'UTF-8'); ?>
        </div>

        <h2 class="fw-bold h3 mb-1 text-dark">
            <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>
        </h2>

        <p class="fw-semibold text-primary mb-3">
            <?= htmlspecialchars($prodi, ENT_QUOTES, 'UTF-8'); ?> &middot; <?= htmlspecialchars($semester, ENT_QUOTES, 'UTF-8'); ?>
        </p>

        <div class="mx-auto" style="max-width: 640px;">
            <strong class="mb-2">
                <strong>Perkenalkan, nama saya <?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?></strong>,
                <strong>mahasiswa <?= htmlspecialchars($prodi, ENT_QUOTES, 'UTF-8'); ?></strong>,
                <strong><?= htmlspecialchars($semester, ENT_QUOTES, 'UTF-8'); ?>.</strong>
            </p>

            <p class="text-secondary mb-4">
                Saya ditugaskan membuat website dengan menggunakan bahasa pemrograman PHP dan styling menggunakan Bootstrap.
            </p>
        </div>

        <a href="index.php?page=home" class="btn btn-success fw-semibold px-4 py-2">
            Kembali ke Halaman Utama
        </a>
    </div>
</section>