<?php
require 'header.php';
require '../config/db.php';

$msg = '';

if (isset($_POST['tambah'])) {
    $nis = (int)$_POST['nis'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $cek = mysqli_prepare($conn, "SELECT nis FROM siswa WHERE nis=?");
    mysqli_stmt_bind_param($cek, 'i', $nis); mysqli_stmt_execute($cek); mysqli_stmt_store_result($cek);
    if (mysqli_stmt_num_rows($cek) > 0) {
        $msg = '<div class="alert alert-danger">NIS sudah terdaftar!</div>';
    } else {
        $ins = mysqli_prepare($conn, "INSERT INTO siswa (nis,nama,kelas,password) VALUES (?,?,?,?)");
        mysqli_stmt_bind_param($ins, 'isss', $nis, $nama, $kelas, $pass); mysqli_stmt_execute($ins);
        $msg = '<div class="alert alert-success">Siswa berhasil ditambahkan!</div>';
    }
}

if (isset($_POST['edit'])) {
    $nis = (int)$_POST['nis'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    if (!empty($_POST['password'])) {
        $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $upd = mysqli_prepare($conn, "UPDATE siswa SET nama=?,kelas=?,password=? WHERE nis=?");
        mysqli_stmt_bind_param($upd, 'sssi', $nama, $kelas, $pass, $nis);
    } else {
        $upd = mysqli_prepare($conn, "UPDATE siswa SET nama=?,kelas=? WHERE nis=?");
        mysqli_stmt_bind_param($upd, 'ssi', $nama, $kelas, $nis);
    }
    mysqli_stmt_execute($upd);
    $msg = '<div class="alert alert-success">Data siswa berhasil diupdate!</div>';
}

if (isset($_GET['hapus'])) {
    $nis = (int)$_GET['hapus'];
    $del = mysqli_prepare($conn, "DELETE FROM siswa WHERE nis=?");
    mysqli_stmt_bind_param($del, 'i', $nis); mysqli_stmt_execute($del);
    $msg = '<div class="alert alert-success">Siswa berhasil dihapus!</div>';
}

$siswa_list  = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nama");
$total_siswa = mysqli_num_rows($siswa_list);
$total_kelas = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT kelas) as t FROM siswa"))['t'];
?>

<style>
.stat-mini{border-radius:14px;padding:18px 22px;color:#fff;position:relative;overflow:hidden}
.stat-mini .bg-icon{font-size:3rem;opacity:.15;position:absolute;right:14px;bottom:6px}
.stat-mini h6{font-size:.78rem;opacity:.9;margin-bottom:4px;font-weight:500}
.stat-mini h3{font-size:1.9rem;font-weight:800;margin:0}
.search-box{position:relative}
.search-box .bi-search{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#aaa}
.search-box input{padding-left:36px;border-radius:10px;border:1.5px solid #e0e0e0;font-size:.88rem}
.search-box input:focus{border-color:#c62828;box-shadow:0 0 0 3px rgba(198,40,40,.1)}
.table-card{border-radius:14px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.07);border:none}
.table-card thead th{background:#fff5f5;color:#7f1d1d;font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.6px;padding:14px 18px;border-bottom:2px solid #fde8e8}
.table-card tbody tr:hover{background:#fff5f5}
.table-card tbody td{padding:13px 18px;vertical-align:middle;border-bottom:1px solid #f3f3f3}
.nis-badge{background:#fde8e8;color:#7f1d1d;font-weight:700;font-size:.82rem;padding:4px 10px;border-radius:8px;display:inline-block}
.kelas-badge{background:#fce4ec;color:#880e4f;font-weight:600;font-size:.82rem;padding:4px 10px;border-radius:8px;display:inline-block}
.avatar-sm{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#7f1d1d,#e53935);color:#fff;font-weight:700;font-size:.85rem;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0}
.btn-action{width:32px;height:32px;padding:0;display:inline-flex;align-items:center;justify-content:center;border-radius:8px}
.empty-state{padding:60px 20px;text-align:center;color:#aaa}
.empty-state i{font-size:3rem;display:block;margin-bottom:12px;color:#c8e6c9}
.modal-content{border-radius:16px;border:none;box-shadow:0 8px 40px rgba(0,0,0,.15)}
.modal-header{border-bottom:1px solid #f0f0f0;padding:18px 24px}
.modal-footer{border-top:1px solid #f0f0f0;padding:14px 24px}
.modal-body{padding:20px 24px}
.form-control,.form-select{border-radius:10px;border:1.5px solid #e0e0e0;font-size:.88rem}
.form-control:focus{border-color:#2e7d32;box-shadow:0 0 0 3px rgba(46,125,50,.1)}
.form-label{font-size:.83rem;font-weight:600;color:#444;margin-bottom:5px}
.input-icon-wrap{position:relative}
.input-icon-wrap .bi{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:#aaa;font-size:.9rem}
.input-icon-wrap input{padding-left:34px}
.modal-icon{width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center;color:#fff}
</style>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold" style="color:#7f1d1d"><i class="bi bi-people-fill me-2"></i>Kelola Siswa</h4>
        <small class="text-muted">Manajemen data siswa terdaftar</small>
    </div>
    <button class="btn d-flex align-items-center gap-2 rounded-3 px-3 py-2" style="background:linear-gradient(135deg,#c62828,#e53935);color:#fff;border:none" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg"></i> Tambah Siswa
    </button>
</div>

<?= $msg ?>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-4">
        <div class="stat-mini" style="background:linear-gradient(135deg,#4a0000,#7f1d1d)">
            <h6>Total Siswa</h6><h3><?= $total_siswa ?></h3>
            <div class="bg-icon"><i class="bi bi-people-fill"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-md-4">
        <div class="stat-mini" style="background:linear-gradient(135deg,#7f1d1d,#b71c1c)">
            <h6>Jumlah Kelas</h6><h3><?= $total_kelas ?></h3>
            <div class="bg-icon"><i class="bi bi-mortarboard-fill"></i></div>
        </div>
    </div>
    <div class="col-md-4 d-none d-md-block">
        <div class="stat-mini" style="background:linear-gradient(135deg,#b71c1c,#ef5350)">
            <h6>Status Sistem</h6><h3 style="font-size:1.1rem;margin-top:6px">Aktif <i class="bi bi-check-circle-fill" style="font-size:1rem"></i></h3>
            <div class="bg-icon"><i class="bi bi-shield-check"></i></div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="card table-card">
    <div class="card-header d-flex justify-content-between align-items-center bg-white" style="padding:14px 18px;border-bottom:1px solid #fde8e8">
        <span class="fw-bold" style="color:#7f1d1d;font-size:.92rem"><i class="bi bi-table me-2" style="color:#c62828"></i>Daftar Siswa</span>
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Cari nama atau NIS..." style="width:220px">
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="siswaTable">
            <thead><tr><th style="width:50px">#</th><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th style="width:100px">Aksi</th></tr></thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($siswa_list)): ?>
                <tr>
                    <td><span class="text-muted" style="font-size:.82rem"><?= $no++ ?></span></td>
                    <td><span class="nis-badge"><?= $row['nis'] ?></span></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-sm"><?= strtoupper(substr($row['nama'], 0, 1)) ?></div>
                            <span class="fw-semibold" style="font-size:.88rem"><?= htmlspecialchars($row['nama']) ?></span>
                        </div>
                    </td>
                    <td><span class="kelas-badge"><?= htmlspecialchars($row['kelas']) ?></span></td>
                    <td>
                        <button class="btn btn-warning btn-action" title="Edit" data-bs-toggle="modal" data-bs-target="#modalEdit"
                            data-nis="<?= $row['nis'] ?>" data-nama="<?= htmlspecialchars($row['nama']) ?>" data-kelas="<?= htmlspecialchars($row['kelas']) ?>">
                            <i class="bi bi-pencil-fill" style="font-size:.8rem"></i>
                        </button>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if ($total_siswa === 0): ?>
                <tr><td colspan="5"><div class="empty-state"><i class="bi bi-people"></i>Belum ada data siswa</div></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-light" style="padding:10px 18px;border-top:1px solid #f0f0f0">
        <small class="text-muted">Menampilkan <span id="rowCount"><?= $total_siswa ?></span> dari <?= $total_siswa ?> siswa</small>
    </div>
</div>

<?php
function modalField($label, $type, $name, $icon, $placeholder='', $id='', $required=true) {
    $req = $required ? 'required' : '';
    $idAttr = $id ? "id=\"$id\"" : '';
    echo "<div class=\"mb-3\"><label class=\"form-label\">$label</label>
    <div class=\"input-icon-wrap\"><i class=\"bi bi-$icon\"></i>
    <input type=\"$type\" name=\"$name\" $idAttr class=\"form-control\" placeholder=\"$placeholder\" $req></div></div>";
}
?>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="modal-icon" style="background:linear-gradient(135deg,#7f1d1d,#e53935)"><i class="bi bi-person-plus-fill"></i></div>
                    <div><h5 class="modal-title mb-0">Tambah Siswa</h5><small class="text-muted" style="font-size:.75rem">Isi data siswa baru</small></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php modalField('NIS','number','nis','hash','Nomor Induk Siswa'); ?>
                <?php modalField('Nama Lengkap','text','nama','person','Nama lengkap siswa'); ?>
                <?php modalField('Kelas','text','kelas','mortarboard','Contoh: X IPA 1'); ?>
                <?php modalField('Password','password','password','lock','Buat password'); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="tambah" class="btn rounded-3 px-4" style="background:linear-gradient(135deg,#c62828,#e53935);color:#fff;border:none">
                    <i class="bi bi-check-lg me-1"></i>Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="modal-icon" style="background:linear-gradient(135deg,#e65100,#f57c00)"><i class="bi bi-pencil-fill"></i></div>
                    <div><h5 class="modal-title mb-0">Edit Siswa</h5><small class="text-muted" style="font-size:.75rem">Perbarui data siswa</small></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="nis" id="editNis">
                <div class="mb-3 p-3 rounded-3" style="background:#fff8e1;border:1px solid #ffe082">
                    <small class="text-muted d-block mb-1" style="font-size:.75rem">NIS (tidak dapat diubah)</small>
                    <span class="nis-badge" id="editNisDisplay"></span>
                </div>
                <?php modalField('Nama Lengkap','text','nama','person','',  'editNama'); ?>
                <?php modalField('Kelas','text','kelas','mortarboard','','editKelas'); ?>
                <div class="mb-1">
                    <label class="form-label">Password Baru <small class="text-muted fw-normal">(kosongkan jika tidak diubah)</small></label>
                    <div class="input-icon-wrap"><i class="bi bi-lock"></i>
                        <input type="password" name="password" class="form-control" placeholder="Biarkan kosong jika tidak diubah">
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <a id="editHapusBtn" href="" class="btn btn-danger rounded-3 px-3" onclick="return confirm('Hapus siswa ini?')"><i class="bi bi-trash-fill me-1"></i>Hapus</a>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="edit" class="btn btn-warning rounded-3 px-4"><i class="bi bi-check-lg me-1"></i>Update</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('modalEdit').addEventListener('show.bs.modal', e => {
    const d = e.relatedTarget.dataset;
    document.getElementById('editNis').value = d.nis;
    document.getElementById('editNisDisplay').textContent = d.nis;
    document.getElementById('editNama').value = d.nama;
    document.getElementById('editKelas').value = d.kelas;
    document.getElementById('editHapusBtn').href = '?hapus=' + d.nis;
});
document.getElementById('searchInput').addEventListener('input', function() {
    const q = this.value.toLowerCase(); let v = 0;
    document.querySelectorAll('#siswaTable tbody tr').forEach(tr => {
        const show = tr.textContent.toLowerCase().includes(q);
        tr.style.display = show ? '' : 'none';
        if (show) v++;
    });
    document.getElementById('rowCount').textContent = v;
});
</script>

<?php require 'footer.php'; ?>
