<?php
require 'header.php';
require '../config/db.php';

$total_aspirasi = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi"))[0];
$total_menunggu = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi WHERE status='Menunggu'"))[0];
$total_proses   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi WHERE status='Proses'"))[0];
$total_selesai  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi WHERE status='Selesai'"))[0];
$total_siswa    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM siswa"))[0];

$aspirasi_terbaru = mysqli_query($conn, "
    SELECT a.*, ip.lokasi, ip.ket, ip.tanggal, ip.foto, s.nama, k.ket_kategori
    FROM aspirasi a
    JOIN input_aspirasi ip ON a.id_pelaporan = ip.id_pelaporan
    JOIN siswa s ON ip.nis = s.nis
    JOIN kategori k ON a.id_kategori = k.id_kategori
    ORDER BY ip.tanggal DESC LIMIT 5
");
?>

<h4 class="mb-1 fw-bold">Dashboard</h4>
<p class="text-muted mb-4" style="font-size:0.88rem">Ringkasan data pengaduan siswa</p>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#e53935,#ef5350)">
            <h6>Total Pengaduan</h6>
            <h2><?= $total_aspirasi ?></h2>
            <i class="bi bi-megaphone stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#ef5350,#f44336)">
            <h6>Menunggu</h6>
            <h2><?= $total_menunggu ?></h2>
            <i class="bi bi-hourglass-split stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#f44336,#ff5252)">
            <h6>Diproses</h6>
            <h2><?= $total_proses ?></h2>
            <i class="bi bi-arrow-repeat stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#ff5252,#ff6e6e)">
            <h6>Selesai</h6>
            <h2><?= $total_selesai ?></h2>
            <i class="bi bi-check-circle stat-icon"></i>
        </div>
    </div>
</div>

<div class="card" style="border-left:4px solid #ef5350">
    <div class="card-header" style="border-bottom:1px solid #ffcdd2"><i class="bi bi-megaphone me-2" style="color:#ef5350"></i>Pengaduan Terbaru</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Siswa</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($aspirasi_terbaru)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['ket_kategori']) ?></td>
                    <td><?= htmlspecialchars($row['lokasi']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
                    <td>
                        <?php
                        $badge = ['Menunggu' => 'warning', 'Proses' => 'info', 'Selesai' => 'success', 'Tolak' => 'danger'];
                        $b = $badge[$row['status']] ?? 'secondary';
                        ?>
                        <span class="badge bg-<?= $b ?>"><?= $row['status'] ?></span>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'footer.php'; ?>
