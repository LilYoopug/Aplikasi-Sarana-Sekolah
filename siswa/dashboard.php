<?php
require 'header.php';
require '../config/db.php';

$nis = $_SESSION['nis'];

$total    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM input_aspirasi WHERE nis=$nis"))[0];
$menunggu = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi a JOIN input_aspirasi ip ON a.id_pelaporan=ip.id_pelaporan WHERE ip.nis=$nis AND a.status='Menunggu'"))[0];
$proses   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi a JOIN input_aspirasi ip ON a.id_pelaporan=ip.id_pelaporan WHERE ip.nis=$nis AND a.status='Proses'"))[0];
$selesai  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi a JOIN input_aspirasi ip ON a.id_pelaporan=ip.id_pelaporan WHERE ip.nis=$nis AND a.status='Selesai'"))[0];
$tolak    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi a JOIN input_aspirasi ip ON a.id_pelaporan=ip.id_pelaporan WHERE ip.nis=$nis AND a.status='Tolak'"))[0];

$terbaru = mysqli_query($conn, "
    SELECT a.*, ip.lokasi, ip.tanggal, k.ket_kategori
    FROM aspirasi a
    JOIN input_aspirasi ip ON a.id_pelaporan = ip.id_pelaporan
    JOIN kategori k ON a.id_kategori = k.id_kategori
    WHERE ip.nis = $nis
    ORDER BY ip.tanggal DESC LIMIT 5 
");
?>

<!-- Header Aplikasi Nya Wok!-->
<div style="margin-bottom:24px">
    <div class="page-title">Halo, <?= htmlspecialchars(explode(' ',$_SESSION['nama'])[0]) ?> 👋</div>
    <div class="page-sub"><?= date('l, d F Y') ?></div>
</div>

<!-- Stat Cards -->
<div class="row g-2 mb-4">
    <?php
    $cards = [
             ['label'=>'Total',    'val'=>$total,    'icon'=>'clipboard-data', 'bg'=>'135deg,#1b5e20,#2e7d32'],
        ['label'=>'Menunggu', 'val'=>$menunggu, 'icon'=>'hourglass-split','bg'=>'135deg,#e65100,#f57c00'],
        ['label'=>'Diproses', 'val'=>$proses,   'icon'=>'arrow-repeat',   'bg'=>'135deg,#1565c0,#1976d2'],
        ['label'=>'Selesai',  'val'=>$selesai,  'icon'=>'check-circle',   'bg'=>'135deg,#00695c,#00897b'],
        ['label'=>'Ditolak',  'val'=>$tolak,    'icon'=>'x-circle',       'bg'=>'135deg,#b71c1c,#c62828'],
    ];
    foreach ($cards as $c):
    ?>
    <div class="col">
        <div class="card text-center py-3 px-2" style="background:linear-gradient(<?= $c['bg'] ?>);border:none">
            <i class="bi bi-<?= $c['icon'] ?>" style="font-size:1.2rem;color:rgba(255,255,255,0.7)"></i>
            <div style="font-size:1.6rem;font-weight:800;color:#fff;line-height:1.2;margin:4px 0"><?= $c['val'] ?></div>
            <div style="font-size:0.72rem;color:rgba(255,255,255,0.85);font-weight:600"><?= $c['label'] ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Laporan Terbaru -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="section-label" style="margin-bottom:0">Laporan Terbaru</div>
    <a href="histori.php" style="font-size:0.78rem;color:#2e7d32;text-decoration:none;font-weight:600">Lihat semua →</a>
</div>

<?php
$status_color = ['Menunggu'=>'#e67e22','Proses'=>'#2980b9','Selesai'=>'#2e7d32','Tolak'=>'#c62828'];
$status_bg    = ['Menunggu'=>'#fef3e2','Proses'=>'#e8f4fd','Selesai'=>'#e8f5e9','Tolak'=>'#fdecea'];
$has_data = false;
while ($row = mysqli_fetch_assoc($terbaru)):
    $has_data = true;
    $sc = $status_color[$row['status']] ?? '#aaa';
    $sb = $status_bg[$row['status']]   ?? '#f5f5f5';
?>
<a href="detail_aspirasi.php?id=<?= $row['id_aspirasi'] ?>" style="text-decoration:none;display:block;margin-bottom:8px">
    <div class="card" style="padding:14px 16px;display:flex;align-items:center;gap:14px;flex-direction:row">
        <div style="flex:1;min-width:0">
            <div style="font-size:0.88rem;font-weight:600;color:#1a1a1a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                <?= htmlspecialchars($row['ket_kategori']) ?>
            </div>
            <div style="font-size:0.75rem;color:#adb5bd;margin-top:3px">
                <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($row['lokasi']) ?>
                &nbsp;·&nbsp;<?= date('d M Y', strtotime($row['tanggal'])) ?>
            </div>
        </div>
        <span style="background:<?= $sb ?>;color:<?= $sc ?>;font-size:0.7rem;font-weight:700;padding:4px 10px;border-radius:6px;white-space:nowrap">
            <?= $row['status'] ?>
        </span>
    </div>
</a>
<?php endwhile; ?>

<?php if (!$has_data): ?>
<div class="card" style="padding:40px;text-align:center">
    <i class="bi bi-inbox" style="font-size:2rem;color:#dee2e6;display:block;margin-bottom:8px"></i>
    <div style="font-size:0.85rem;color:#adb5bd;margin-bottom:14px">Belum ada laporan</div>
    <a href="submit_aspirasi.php" class="btn btn-primary btn-sm" style="width:fit-content;margin:0 auto">Buat Laporan</a>
</div>
<?php endif; ?>

<!-- Aksi Cepat -->
<div class="section-label mt-4">Aksi Cepat</div>
<div class="row g-3">
    <div class="col-6 col-md-4">
        <a href="submit_aspirasi.php" style="text-decoration:none">
            <div class="card p-3 text-center" style="border:2px dashed #c8e6c9;background:#f1f8f1;transition:box-shadow 0.15s">
                <i class="bi bi-plus-circle" style="font-size:1.8rem;color:#2e7d32;margin-bottom:6px"></i>
                <div style="font-size:0.82rem;font-weight:600;color:#2e7d32">Buat Laporan</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4">
        <a href="histori.php" style="text-decoration:none">
            <div class="card p-3 text-center" style="border:2px dashed #bbdefb;background:#f0f7ff;transition:box-shadow 0.15s">
                <i class="bi bi-clock-history" style="font-size:1.8rem;color:#1565c0;margin-bottom:6px"></i>
                <div style="font-size:0.82rem;font-weight:600;color:#1565c0">Riwayat Laporan</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4">
        <a href="../logout.php" style="text-decoration:none">
            <div class="card p-3 text-center" style="border:2px dashed #ffcdd2;background:#fff5f5;transition:box-shadow 0.15s">
                <i class="bi bi-box-arrow-right" style="font-size:1.8rem;color:#c62828;margin-bottom:6px"></i>
                <div style="font-size:0.82rem;font-weight:600;color:#c62828">Keluar</div>
            </div>
        </a>
    </div>
</div>

<?php require 'footer.php'; ?>
