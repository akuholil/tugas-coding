<?php

/** @var mysqli $koneksi */
$title = "HALAMAN UTAMA";
?>
<link rel="stylesheet" href="pages/bootstrap/css/bootstrap.min.css">

<section class="p-4 p-md-5 mb-4 rounded-4 text-white shadow"
    style="background: linear-gradient(135deg, var(--primary, #1e3a8a) 0%, #0f172a 100%);">
    <div class="col-lg-8">
        <span class="badge rounded-pill bg-light bg-opacity-25 text-white text-uppercase mb-3 px-3 py-2">
            Website Mahasiswa Baru
        </span>

        <h1 class="fw-bold display-6 mb-2">
            <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>
        </h1>
        <a href="pages/tambah.php" class="btn btn-success fw-semibold px-4 py-2">
            <span class="me-1">+</span>
            Tambah Data Mahasiswa
        </a>
    </div>
</section>

<section class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="rounded-pill bg-primary d-inline-block" style="width: 8px; height: 24px;"></span>
            <h2 class="h5 fw-bold mb-0 text-primary">Daftar Mahasiswa</h2>
            <hr class="flex-grow-1 my-0 ms-2">
        </div>

        <?php
        $query = mysqli_query(
            $koneksi,
            "SELECT
                uas_mahasiswa.id,
                uas_mahasiswa.`nama-lengkap`,
                uas_mahasiswa.alamat,
                prodi.program_study AS prodi
             FROM uas_mahasiswa
             LEFT JOIN prodi
                ON uas_mahasiswa.prodi_id = prodi.id
             ORDER BY uas_mahasiswa.id DESC"
        );

        if (!$query) {
            die("Query database gagal: " . mysqli_error($koneksi));
        }
        ?>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">Nama Lengkap</th>
                        <th class="text-center">Prodi</th>
                        <th class="text-center">Alamat</th>
                        <th class="text-center" style="width: 220px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (mysqli_num_rows($query) === 0): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Belum ada data mahasiswa.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php while ($row = mysqli_fetch_assoc($query)): ?>
                            <?php
                            $id           = (int) $row['id'];
                            $nama_lengkap = trim($row['nama-lengkap'] ?? '');
                            $prodi        = trim($row['prodi'] ?? '');
                            $alamat       = trim($row['alamat'] ?? '');
                            ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($nama_lengkap !== '' ? $nama_lengkap : '-', ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($prodi !== '' ? $prodi : '-', ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($alamat !== '' ? $alamat : '-', ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex flex-wrap justify-content-center gap-1">
                                        <a href="index.php?page=show&id=<?= $id; ?>"
                                            class="btn btn-sm btn-outline-info">
                                            Show
                                        </a>

                                        <a href="index.php?page=edit&id=<?= $id; ?>"
                                            class="btn btn-sm btn-outline-warning text-dark">
                                            Edit
                                        </a>

                                        <a href="pages/hapus.php?id=<?= $id; ?>"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php mysqli_free_result($query); ?>
    </div>
</section>