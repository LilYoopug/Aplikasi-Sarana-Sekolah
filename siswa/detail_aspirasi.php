<?php
require 'header.php';
require '../config/db.php';

$nis = $_SESSION['nis'];
$id  = (int)$_GET['id'];

    $aspirasi = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT a.*, ip.lokasi, ip.ket, ip.tanggal, ip.foto, k.ket_kategori, a.foto_feedback
    FROM aspirasi a
    JOIN input_aspirasi ip ON a.id_pelaporan = ip.id_pelaporan
    JOIN kategori k ON a.id_kategori = k.id_kategori
    WHERE a.id_aspirasi = $id AND ip.nis = $nis
    "));

if (!$aspirasi) {
    echo '<div class="card" style="padding:40px;text-align:center"><i class="bi bi-exclamation-circle" style="font-size:2rem;color:#e03131;display:block;margin-bottom:8px"></i><div style="color:#666;font-size:0.85rem">Data tidak ditemukan</div><a href="histori.php" class="btn btn-primary btn-sm mt-3">Kembali</a></div>';
    require 'footer.php';
    exit;
}

$status_color = ['Menunggu'=>'#e67e22','Proses'=>'#2980b9','Selesai'=>'#2e7d32','Tolak'=>'#c62828'];
$status_bg    = ['Menunggu'=>'#fef3e2','Proses'=>'#e8f4fd','Selesai'=>'#e8f5e9','Tolak'=>'#fdecea'];
$progress     = ['Menunggu'=>10,'Proses'=>55,'Selesai'=>100,'Tolak'=>100];
$sc  = $status_color[$aspirasi['status']] ?? '#aaa';
$sb  = $status_bg[$aspirasi['status']]   ?? '#f5f5f5';
$pct = $progress[$aspirasi['status']]    ?? 0;
?>

<!-- Back -->
<a href="histori.php" style="display:inline-flex;align-items:center;gap:6px;color:#2e7d32;text-decoration:none;font-size:0.82rem;font-weight:600;margin-bottom:20px">
    <i class="bi bi-arrow-left"></i> Kembali
</a>

<div class="row g-3">
    <div class="col-md-7">
        <!-- Status -->
        <div class="card mb-3" style="padding:16px 18px">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
                <div>
                    <div style="font-size:0.7rem;color:#adb5bd;font-weight:700;text-transform:uppercase;letter-spacing:0.5px">Status</div>
                    <div style="font-size:1rem;font-weight:700;color:#1a1a1a;margin-top:2px"><?= $aspirasi['status'] ?></div>
                </div>
                <span style="background:<?= $sb ?>;color:<?= $sc ?>;font-size:0.75rem;font-weight:700;padding:6px 14px;border-radius:8px">
                    <?= $aspirasi['status'] ?>
                </span>
            </div>
            <div style="height:6px;background:#f0f0f0;border-radius:6px;overflow:hidden">
                <div style="width:<?= $pct ?>%;height:100%;background:<?= $sc ?>;border-radius:6px;transition:width 0.6s"></div>
            </div>
            <div style="font-size:0.7rem;color:#adb5bd;margin-top:4px;text-align:right"><?= $pct ?>%</div>
        </div>

        <!-- Detail -->
        <div class="card">
            <div class="card-header">Detail Laporan</div>
            <div style="padding:0">
                <?php
                $fields = [
                    ['label'=>'Kategori',  'value'=>htmlspecialchars($aspirasi['ket_kategori'])],
                    ['label'=>'Lokasi',    'value'=>htmlspecialchars($aspirasi['lokasi'])],
                    ['label'=>'Tanggal',   'value'=>date('d F Y, H:i', strtotime($aspirasi['tanggal']))],
                    ['label'=>'Keterangan','value'=>nl2br(htmlspecialchars($aspirasi['ket'])), 'multiline'=>true],
                ];
                foreach ($fields as $i => $f):
                ?>
                <div style="padding:12px 18px;<?= $i < count($fields)-1 ? 'border-bottom:1px solid #e9ecef' : '' ?>">
                    <div style="font-size:0.7rem;color:#adb5bd;font-weight:700;text-transform:uppercase;letter-spacing:0.4px"><?= $f['label'] ?></div>
                    <div style="font-size:<?= !empty($f['multiline']) ? '0.85rem;color:#444' : '0.88rem;font-weight:600;color:#1a1a1a' ?>;margin-top:<?= !empty($f['multiline']) ? '6px;line-height:1.7' : '3px' ?>"><?= $f['value'] ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <?php if ($aspirasi['foto']): ?>
        <div class="card mb-3">
            <div class="card-header">Foto Bukti</div>
            <div style="padding:14px;text-align:center">
                <img src="../uploads/<?= htmlspecialchars($aspirasi['foto']) ?>" class="img-fluid" style="border-radius:8px;max-height:220px;object-fit:cover;width:100%">
            </div>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">Tanggapan Admin</div>
            <div style="padding:14px 16px">
                <?php if ($aspirasi['feedback']): ?>
                <div style="background:#e8f5e9;border-radius:8px;padding:12px 14px;font-size:0.85rem;color:#333;line-height:1.7;border-left:3px solid #2e7d32">
                    <?= nl2br(htmlspecialchars($aspirasi['feedback'])) ?>
                </div>
                <?php if ($aspirasi['foto_feedback']): ?>
                <div style="margin-top:14px;text-align:center">
                    <img src="../uploads/<?= htmlspecialchars($aspirasi['foto_feedback']) ?>" class="img-fluid" style="border-radius:8px;max-height:220px;object-fit:cover;width:100%">
                </div>
                <?php endif; ?>
                <?php else: ?>
                <div style="text-align:center;padding:20px 0;color:#adb5bd">
                    <i class="bi bi-chat-square-dots" style="font-size:1.8rem;display:block;margin-bottom:6px"></i>
                    <div style="font-size:0.8rem">Belum ada tanggapan</div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
