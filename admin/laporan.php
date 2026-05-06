<?php
require 'header.php';
require '../config/db.php';

$filter_status    = $_GET['status'] ?? '';
$filter_kategori  = $_GET['kategori'] ?? '';
$filter_dari      = $_GET['dari'] ?? '';
$filter_sampai    = $_GET['sampai'] ?? '';

$where = ["1=1"];
if ($filter_status)   $where[] = "a.status = '" . mysqli_real_escape_string($conn, $filter_status) . "'";
if ($filter_kategori) $where[] = "a.id_kategori = " . (int)$filter_kategori;
if ($filter_dari)     $where[] = "ip.tanggal >= '" . mysqli_real_escape_string($conn, $filter_dari) . " 00:00:00'";
if ($filter_sampai)   $where[] = "ip.tanggal <= '" . mysqli_real_escape_string($conn, $filter_sampai) . " 23:59:59'";
$where_sql = implode(' AND ', $where);

$data = mysqli_query($conn, "
    SELECT a.id_aspirasi, a.status, a.feedback,
           ip.lokasi, ip.ket, ip.tanggal,
           s.nis, s.nama, s.kelas,
           k.ket_kategori
    FROM aspirasi a
    JOIN input_aspirasi ip ON a.id_pelaporan = ip.id_pelaporan
    JOIN siswa s ON ip.nis = s.nis
    JOIN kategori k ON a.id_kategori = k.id_kategori
    WHERE $where_sql
    ORDER BY ip.tanggal DESC
");

$kategori_list = mysqli_query($conn, "SELECT * FROM kategori ORDER BY ket_kategori");

$rekap = [
    'Total'    => mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi a JOIN input_aspirasi ip ON a.id_pelaporan=ip.id_pelaporan JOIN siswa s ON ip.nis=s.nis JOIN kategori k ON a.id_kategori=k.id_kategori WHERE $where_sql"))[0],
    'Menunggu' => mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi a JOIN input_aspirasi ip ON a.id_pelaporan=ip.id_pelaporan JOIN siswa s ON ip.nis=s.nis JOIN kategori k ON a.id_kategori=k.id_kategori WHERE $where_sql AND a.status='Menunggu'"))[0],
    'Proses'   => mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi a JOIN input_aspirasi ip ON a.id_pelaporan=ip.id_pelaporan JOIN siswa s ON ip.nis=s.nis JOIN kategori k ON a.id_kategori=k.id_kategori WHERE $where_sql AND a.status='Proses'"))[0],
    'Selesai'  => mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi a JOIN input_aspirasi ip ON a.id_pelaporan=ip.id_pelaporan JOIN siswa s ON ip.nis=s.nis JOIN kategori k ON a.id_kategori=k.id_kategori WHERE $where_sql AND a.status='Selesai'"))[0],
    'Tolak'    => mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi a JOIN input_aspirasi ip ON a.id_pelaporan=ip.id_pelaporan JOIN siswa s ON ip.nis=s.nis JOIN kategori k ON a.id_kategori=k.id_kategori WHERE $where_sql AND a.status='Tolak'"))[0],
];

$query_string = http_build_query($_GET);
?>

<h4 class="mb-1 fw-bold">Laporan Pengaduan</h4>
<p class="text-muted mb-4" style="font-size:.88rem">Filter dan cetak laporan dalam format PDF</p>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-funnel me-2" style="color:#ef5350"></i>Filter Laporan</div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold" style="font-size:.82rem">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <?php foreach (['Menunggu','Proses','Selesai','Tolak'] as $s): ?>
                    <option value="<?= $s ?>" <?= $filter_status==$s?'selected':'' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold" style="font-size:.82rem">Kategori</label>
                <select name="kategori" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    <?php mysqli_data_seek($kategori_list, 0); while ($k = mysqli_fetch_assoc($kategori_list)): ?>
                    <option value="<?= $k['id_kategori'] ?>" <?= $filter_kategori==$k['id_kategori']?'selected':'' ?>><?= htmlspecialchars($k['ket_kategori']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold" style="font-size:.82rem">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control form-control-sm" value="<?= htmlspecialchars($filter_dari) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold" style="font-size:.82rem">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control form-control-sm" value="<?= htmlspecialchars($filter_sampai) ?>">
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="laporan.php" class="btn btn-secondary btn-sm"><i class="bi bi-x"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Rekap -->
<div class="row g-3 mb-4">
    <?php
    $rekap_style = [
        'Total'    => 'linear-gradient(135deg,#e53935,#ef5350)',
        'Menunggu' => 'linear-gradient(135deg,#f57c00,#ffa726)',
        'Proses'   => 'linear-gradient(135deg,#0288d1,#29b6f6)',
        'Selesai'  => 'linear-gradient(135deg,#2e7d32,#66bb6a)',
        'Tolak'    => 'linear-gradient(135deg,#6d4c41,#a1887f)',
    ];
    foreach ($rekap as $label => $val): ?>
    <div class="col">
        <div class="stat-card" style="background:<?= $rekap_style[$label] ?>">
            <h6><?= $label ?></h6>
            <h2><?= $val ?></h2>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Tabel + Tombol Cetak -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-table me-2" style="color:#ef5350"></i>Data Pengaduan (<?= $rekap['Total'] ?> data)</span>
        <a href="cetak_laporan.php?<?= htmlspecialchars($query_string) ?>"
           class="btn btn-primary btn-sm">
            <i class="bi bi-file-earmark-arrow-down me-1"></i>Download PDF
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:40px">No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Keterangan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $badge = ['Menunggu'=>'warning','Proses'=>'info','Selesai'=>'success','Tolak'=>'danger'];
                    while ($row = mysqli_fetch_assoc($data)):
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['kelas']) ?></td>
                        <td><?= htmlspecialchars($row['ket_kategori']) ?></td>
                        <td><?= htmlspecialchars($row['lokasi']) ?></td>
                        <td><?= htmlspecialchars($row['ket']) ?></td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                        <td><span class="badge bg-<?= $badge[$row['status']] ?? 'secondary' ?>"><?= $row['status'] ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if ($rekap['Total'] == 0): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data ditemukan</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
