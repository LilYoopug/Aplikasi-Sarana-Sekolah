<?php
require 'header.php';
require '../config/db.php';

$aspirasi = mysqli_query($conn, "
    SELECT a.*, ip.lokasi, ip.tanggal, s.nama, s.kelas, k.ket_kategori
    FROM aspirasi a
    JOIN input_aspirasi ip ON a.id_pelaporan = ip.id_pelaporan
    JOIN siswa s ON ip.nis = s.nis
    JOIN kategori k ON a.id_kategori = k.id_kategori
    WHERE a.status IN ('Selesai', 'Tolak')
    ORDER BY ip.tanggal DESC
");
?>

<h4 class="mb-4">Histori Aspirasi (Selesai & Ditolak)</h4>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Feedback</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($aspirasi)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['kelas']) ?></td>
                    <td><?= htmlspecialchars($row['ket_kategori']) ?></td>
                    <td><?= htmlspecialchars($row['lokasi']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
                    <td>
                        <?php if ($row['status'] === 'Selesai'): ?>
                            <span class="badge bg-success">Selesai</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Tolak</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $row['feedback'] ? '<span class="badge bg-success">Ada</span>' : '<span class="badge bg-secondary">Belum</span>' ?></td>
                    <td>
                        <a href="detail_aspirasi.php?id=<?= $row['id_aspirasi'] ?>" class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'footer.php'; ?>
