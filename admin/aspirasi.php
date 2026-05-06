<?php
require 'header.php';
require '../config/db.php';

// Filter
$where = "WHERE 1=1";
if (!empty($_GET['tanggal']))     $where .= " AND DATE(ip.tanggal) = '" . mysqli_real_escape_string($conn, $_GET['tanggal']) . "'";
if (!empty($_GET['bulan']))       $where .= " AND DATE_FORMAT(ip.tanggal, '%Y-%m') = '" . mysqli_real_escape_string($conn, $_GET['bulan']) . "'";
if (!empty($_GET['nis']))         $where .= " AND ip.nis = " . (int)$_GET['nis'];
if (!empty($_GET['id_kategori'])) $where .= " AND a.id_kategori = " . (int)$_GET['id_kategori'];
if (!empty($_GET['status']))      $where .= " AND a.status = '" . mysqli_real_escape_string($conn, $_GET['status']) . "'";

$aspirasi = mysqli_query($conn, "
    SELECT a.*, ip.id_pelaporan, ip.lokasi, ip.ket, ip.tanggal, ip.foto, s.nama, s.kelas, k.ket_kategori
    FROM aspirasi a
    JOIN input_aspirasi ip ON a.id_pelaporan = ip.id_pelaporan
    JOIN siswa s ON ip.nis = s.nis
    JOIN kategori k ON a.id_kategori = k.id_kategori
    $where ORDER BY ip.tanggal DESC
");

if (isset($_POST['update_status'])) {
    $id_aspirasi = (int)$_POST['id_aspirasi'];
    $status      = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE aspirasi SET status='$status' WHERE id_aspirasi=$id_aspirasi");
    header('Location: aspirasi.php?' . http_build_query($_GET));
    exit;
}

$siswa_list    = mysqli_query($conn, "SELECT nis, nama FROM siswa ORDER BY nama");
$kategori_list = mysqli_query($conn, "SELECT * FROM kategori ORDER BY ket_kategori");
?>

<h4 class="mb-4">List Aspirasi</h4>

<?php if (isset($_GET['deleted'])): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    Aspirasi berhasil dihapus!
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="d-flex align-items-end gap-2 flex-wrap">
            <div style="flex:1;min-width:120px">
                <label class="form-label">Per Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?= $_GET['tanggal'] ?? '' ?>">
            </div>
            <div style="flex:1;min-width:120px">
                <label class="form-label">Per Bulan</label>
                <input type="month" name="bulan" class="form-control" value="<?= $_GET['bulan'] ?? '' ?>">
            </div>
            <div style="flex:2;min-width:150px">
                <label class="form-label">Per Siswa</label>
                <select name="nis" class="form-select">
                    <option value="">-- Semua Siswa --</option>
                    <?php while ($s = mysqli_fetch_assoc($siswa_list)): ?>
                    <option value="<?= $s['nis'] ?>" <?= (isset($_GET['nis']) && $_GET['nis'] == $s['nis']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['nama']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div style="flex:2;min-width:150px">
                <label class="form-label">Per Kategori</label>
                <select name="id_kategori" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    <?php while ($k = mysqli_fetch_assoc($kategori_list)): ?>
                    <option value="<?= $k['id_kategori'] ?>" <?= (isset($_GET['id_kategori']) && $_GET['id_kategori'] == $k['id_kategori']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k['ket_kategori']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div style="flex:1;min-width:130px">
                <label class="form-label">Per Status</label>
                <input type="text" name="status" class="form-control" placeholder="Cari status..." value="<?= htmlspecialchars($_GET['status'] ?? '') ?>">
            </div>
            <div class="d-flex gap-2" style="padding-bottom:1px">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="aspirasi.php" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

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
                        <?php
                        $badge = ['Menunggu' => 'warning', 'Proses' => 'info', 'Selesai' => 'success', 'Tolak' => 'danger'];
                        $b = $badge[$row['status']] ?? 'secondary';
                        ?>
                        <span class="badge bg-<?= $b ?>"><?= $row['status'] ?></span>
                    </td>
                    <td class="d-flex gap-1">
                        <a href="detail_aspirasi.php?id=<?= $row['id_aspirasi'] ?>" class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                        <form method="POST" action="detail_aspirasi.php?id=<?= $row['id_aspirasi'] ?>" onsubmit="return confirm('Hapus aspirasi ini?')">
                            <button type="submit" name="hapus" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'footer.php'; ?>
