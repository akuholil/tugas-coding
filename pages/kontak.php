<?php
$judul  = "Contact Saya";
$email  = "cholil@gmail.com";
$no_hp  = "805773097245";
$alamat = "Sampang";
?>
<link rel="stylesheet" href="pages/bootstrap/css/bootstrap.min.css">

<section class="p-4 p-md-5 mb-4 rounded-4 text-white shadow"
    style="background: linear-gradient(135deg, var(--primary, #1e3a8a) 0%, #0f172a 100%);">
    <div class="col-lg-8">
        <span class="badge rounded-pill bg-light bg-opacity-25 text-white text-uppercase mb-3 px-3 py-2">
            Informasi
        </span>

        <h1 class="fw-bold display-6 mb-2">
            <?= htmlspecialchars($judul, ENT_QUOTES, 'UTF-8'); ?>
        </h1>

        <p class="lead text-light mb-0">
            Berikut ini informasi kontak saya untuk keperluan tugas UAS dan komunikasi.
        </p>
    </div>
</section>

<section class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex align-items-center gap-2 mb-4">
            <span class="rounded-pill bg-primary d-inline-block" style="width: 8px; height: 24px;"></span>
            <h2 class="h5 fw-bold mb-0 text-primary">Informasi Kontak Saya</h2>
            <hr class="flex-grow-1 my-0 ms-2">
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                    <div class="small text-uppercase text-muted fw-semibold mb-1">No HP</div>
                    <div class="fw-bold text-dark">
                        <?= htmlspecialchars($no_hp, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                    <div class="small text-uppercase text-muted fw-semibold mb-1">Email</div>
                    <div class="fw-bold text-dark text-break">
                        <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="border rounded-3 p-3 h-100 bg-light bg-opacity-50">
                    <div class="small text-uppercase text-muted fw-semibold mb-1">Alamat</div>
                    <div class="fw-bold text-dark">
                        <?= htmlspecialchars($alamat, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="index.php?page=home" class="btn btn-success fw-semibold px-4 py-2">
                Kembali ke Home
            </a>
        </div>
    </div>
</section>