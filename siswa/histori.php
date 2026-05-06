<?php
require 'header.php';
require '../config/db.php';

$nis = $_SESSION['nis'];

$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$where_status = $filter_status ? "AND a.status = '" . mysqli_real_escape_string($conn, $filter_status) . "'" : '';

$aspirasi = mysqli_query($conn, "
    SELECT a.*, ip.lokasi, ip.tanggal, k.ket_kategori
    FROM aspirasi a
    JOIN input_aspirasi ip ON a.id_pelaporan = ip.id_pelaporan
    JOIN kategori k ON a.id_kategori = k.id_kategori
    WHERE ip.nis = $nis $where_status
    ORDER BY ip.tanggal DESC
");
?>

<div class="page-title">Riwayat Laporan</div>
<div class="page-sub">Semua laporan yang pernah kamu kirim</div>

<?php 
if (isset($_SESSION['submit_success'])) {
    $success_msg = $_SESSION['submit_success'];
    unset($_SESSION['submit_success']);
?>
<div class="card mb-3" style="padding:14px 16px;border-left:3px solid #2e7d32;display:flex;align-items:center;gap:10px;flex-direction:row">
    <i class="bi bi-check-circle-fill" style="color:#2e7d32;font-size:1.1rem;flex-shrink:0"></i>
    <span style="font-size:0.85rem;color:#333"><?= htmlspecialchars($success_msg) ?></span>
</div>
<?php } ?>

<form method="GET" style="display:flex;gap:8px;margin-bottom:12px;align-items:center">
    <select name="status" class="form-select form-select-sm" style="flex:1">
        <option value="">Semua Status</option>
        <option value="Menunggu" <?= $filter_status=='Menunggu'?'selected':'' ?>>Menunggu</option>
        <option value="Proses" <?= $filter_status=='Proses'?'selected':'' ?>>Proses</option>
        <option value="Selesai" <?= $filter_status=='Selesai'?'selected':'' ?>>Selesai</option>
        <option value="Tolak" <?= $filter_status=='Tolak'?'selected':'' ?>>Tolak</option>
    </select>
    <button type="submit" class="btn" style="background:#2e7d32;border-color:#2e7d32;color:#fff;border-radius:8px;font-weight:600">Filter</button>
    <a href="histori.php" class="btn" style="background:#fff;border:1px solid #2e7d32;color:#2e7d32;border-radius:8px;font-weight:600">Reset</a>
</form>

<?php
$status_color = ['Menunggu'=>'#e67e22','Proses'=>'#2980b9','Selesai'=>'#2e7d32','Tolak'=>'#c62828'];
$status_bg    = ['Menunggu'=>'#fef3e2','Proses'=>'#e8f4fd','Selesai'=>'#e8f5e9','Tolak'=>'#fdecea'];
$has_data = false;

while ($row = mysqli_fetch_assoc($aspirasi)):
    $has_data = true;
    $sc = $status_color[$row['status']] ?? '#aaa';
    $sb = $status_bg[$row['status']]   ?? '#f5f5f5';
?>
<a href="detail_aspirasi.php?id=<?= $row['id_aspirasi'] ?>" style="text-decoration:none;display:block;margin-bottom:8px">
    <div class="card" style="padding:14px 16px">
        <div style="display:flex;align-items:center;gap:14px">
            <div style="flex:1;min-width:0">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px">
                    <div style="font-size:0.88rem;font-weight:600;color:#1a1a1a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        <?= htmlspecialchars($row['ket_kategori']) ?>
                    </div>
                    <span style="background:<?= $sb ?>;color:<?= $sc ?>;font-size:0.7rem;font-weight:700;padding:4px 10px;border-radius:6px;white-space:nowrap;flex-shrink:0">
                        <?= $row['status'] ?>
                    </span>
                </div>
                <div style="font-size:0.75rem;color:#adb5bd;margin-top:4px">
                    <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($row['lokasi']) ?>
                    &nbsp;·&nbsp;<i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($row['tanggal'])) ?>
                    <?php if ($row['feedback']): ?>
                    &nbsp;·&nbsp;<span style="color:#2e7d32;font-weight:600"><i class="bi bi-chat-dots me-1"></i>Ada feedback</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</a>
<?php endwhile; ?>

<?php if (!$has_data): ?>
<div class="card" style="padding:48px;text-align:center">
    <i class="bi bi-inbox" style="font-size:2.2rem;color:#dee2e6;display:block;margin-bottom:10px"></i>
    <div style="font-size:0.85rem;color:#adb5bd;margin-bottom:14px">Belum ada laporan</div>
    <a href="submit_aspirasi.php" class="btn btn-primary btn-sm" style="width:fit-content;margin:0 auto">Buat Laporan Pertama</a>
</div>
<?php endif; ?>

<?php require 'footer.php'; ?>
