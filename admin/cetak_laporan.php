<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); exit;
}
require '../config/db.php';
require 'lib/fpdf.php';

$filter_status   = $_GET['status'] ?? '';
$filter_kategori = $_GET['kategori'] ?? '';
$filter_dari     = $_GET['dari'] ?? '';
$filter_sampai   = $_GET['sampai'] ?? '';

$where = ["1=1"];
if ($filter_status)   $where[] = "a.status = '" . mysqli_real_escape_string($conn, $filter_status) . "'";
if ($filter_kategori) $where[] = "a.id_kategori = " . (int)$filter_kategori;
if ($filter_dari)     $where[] = "ip.tanggal >= '" . mysqli_real_escape_string($conn, $filter_dari) . " 00:00:00'";
if ($filter_sampai)   $where[] = "ip.tanggal <= '" . mysqli_real_escape_string($conn, $filter_sampai) . " 23:59:59'";
$where_sql = implode(' AND ', $where);

$data = mysqli_query($conn, "
    SELECT a.status, ip.lokasi, ip.ket, ip.tanggal,
           s.nama, s.kelas, k.ket_kategori
    FROM aspirasi a
    JOIN input_aspirasi ip ON a.id_pelaporan = ip.id_pelaporan
    JOIN siswa s ON ip.nis = s.nis
    JOIN kategori k ON a.id_kategori = k.id_kategori
    WHERE $where_sql ORDER BY ip.tanggal DESC
");

$rekap = [];
foreach (['Total'=>'', 'Menunggu'=>"AND a.status='Menunggu'", 'Proses'=>"AND a.status='Proses'", 'Selesai'=>"AND a.status='Selesai'", 'Tolak'=>"AND a.status='Tolak'"] as $lbl => $cond) {
    $rekap[$lbl] = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM aspirasi a JOIN input_aspirasi ip ON a.id_pelaporan=ip.id_pelaporan JOIN siswa s ON ip.nis=s.nis JOIN kategori k ON a.id_kategori=k.id_kategori WHERE $where_sql $cond"))[0];
}

$label_filter = [];
if ($filter_status)   $label_filter[] = "Status: $filter_status";
if ($filter_kategori) {
    $kn = mysqli_fetch_assoc(mysqli_query($conn, "SELECT ket_kategori FROM kategori WHERE id_kategori=" . (int)$filter_kategori));
    if ($kn) $label_filter[] = "Kategori: " . $kn['ket_kategori'];
}
if ($filter_dari)   $label_filter[] = "Dari: " . date('d/m/Y', strtotime($filter_dari));
if ($filter_sampai) $label_filter[] = "Sampai: " . date('d/m/Y', strtotime($filter_sampai));

// ── Helper: konversi UTF-8 → latin1 agar FPDF bisa render ──
function u($str) {
    return iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $str);
}

// ── Buat PDF ──
$pdf = new FPDF('L', 'mm', 'A4'); // Landscape A4
$pdf->SetAutoPageBreak(true, 15);
$pdf->AddPage();
$pdf->SetMargins(14, 14, 14);

// ── Header Dokumen ──
$pdf->SetFillColor(183, 28, 28);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, u('LAPORAN PENGADUAN SISWA'), 0, 1, 'C', true);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(0, 6, u('Sistem Pengaduan Siswa - Admin Panel'), 0, 1, 'C', true);
$pdf->Ln(3);

// ── Meta info ──
$pdf->SetTextColor(80, 80, 80);
$pdf->SetFont('Arial', '', 8);
$filter_text = $label_filter ? implode(' | ', $label_filter) : 'Semua Data';
$pdf->Cell(0, 5, u('Filter: ' . $filter_text), 0, 1, 'L');
$pdf->Cell(0, 5, u('Dicetak: ' . date('d/m/Y H:i') . '   Oleh: ' . $_SESSION['username']), 0, 1, 'L');
$pdf->Ln(3);

// ── Rekap ──
$pdf->SetFont('Arial', 'B', 8);
$pdf->SetTextColor(50, 50, 50);
$rekap_colors = [
    'Total'    => [183, 28, 28],
    'Menunggu' => [230, 120, 0],
    'Proses'   => [2, 119, 189],
    'Selesai'  => [46, 125, 50],
    'Tolak'    => [109, 76, 65],
];
$box_w = (297 - 28 - 16) / 5; // landscape width minus margins, 5 boxes
foreach ($rekap as $lbl => $val) {
    [$r, $g, $b] = $rekap_colors[$lbl];
    $pdf->SetFillColor($r, $g, $b);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell($box_w, 10, $val, 0, 0, 'C', true);
}
$pdf->Ln(10);
foreach ($rekap as $lbl => $val) {
    [$r, $g, $b] = $rekap_colors[$lbl];
    $pdf->SetFillColor($r + 40 > 255 ? 255 : $r + 40, $g + 40 > 255 ? 255 : $g + 40, $b + 40 > 255 ? 255 : $b + 40);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetFont('Arial', '', 8);
    $pdf->Cell($box_w, 6, u($lbl), 0, 0, 'C', true);
}
$pdf->Ln(10);

// ── Header Tabel ──
$cols = [
    'No'         => 10,
    'Nama Siswa' => 50,
    'Kelas'      => 18,
    'Kategori'   => 35,
    'Lokasi'     => 45,
    'Keterangan' => 70,
    'Tanggal'    => 25,
    'Status'     => 20,
];
$pdf->SetFillColor(183, 28, 28);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 8);
foreach ($cols as $label => $w) {
    $pdf->Cell($w, 7, u($label), 1, 0, 'C', true);
}
$pdf->Ln();

// ── Baris Data ──
$status_colors = [
    'Menunggu' => [255, 193, 7],
    'Proses'   => [13, 202, 240],
    'Selesai'  => [25, 135, 84],
    'Tolak'    => [220, 53, 69],
];
$no = 1;
$fill = false;
while ($row = mysqli_fetch_assoc($data)) {
    $pdf->SetTextColor(40, 40, 40);
    $pdf->SetFont('Arial', '', 8);
    $pdf->SetFillColor($fill ? 255 : 255, $fill ? 245 : 255, $fill ? 245 : 255);

    $row_h = 6;
    $pdf->Cell($cols['No'], $row_h, $no++, 1, 0, 'C', $fill);
    $pdf->Cell($cols['Nama Siswa'], $row_h, u($row['nama']), 1, 0, 'L', $fill);
    $pdf->Cell($cols['Kelas'], $row_h, u($row['kelas']), 1, 0, 'C', $fill);
    $pdf->Cell($cols['Kategori'], $row_h, u($row['ket_kategori']), 1, 0, 'L', $fill);
    $pdf->Cell($cols['Lokasi'], $row_h, u($row['lokasi']), 1, 0, 'L', $fill);
    $pdf->Cell($cols['Keterangan'], $row_h, u(mb_strimwidth($row['ket'], 0, 55, '...')), 1, 0, 'L', $fill);
    $pdf->Cell($cols['Tanggal'], $row_h, date('d/m/Y', strtotime($row['tanggal'])), 1, 0, 'C', $fill);

    // Status badge warna
    [$sr, $sg, $sb] = $status_colors[$row['status']] ?? [108, 117, 125];
    $pdf->SetFillColor($sr, $sg, $sb);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetFont('Arial', 'B', 7);
    $pdf->Cell($cols['Status'], $row_h, u($row['status']), 1, 0, 'C', true);

    $pdf->Ln();
    $fill = !$fill;
    // Reset untuk baris berikutnya
    $pdf->SetFillColor($fill ? 255 : 255, $fill ? 245 : 255, $fill ? 245 : 255);
    $pdf->SetFont('Arial', '', 8);
    $pdf->SetTextColor(40, 40, 40);
}

if ($rekap['Total'] == 0) {
    $pdf->SetTextColor(150, 150, 150);
    $pdf->SetFont('Arial', 'I', 9);
    $pdf->Cell(0, 10, u('Tidak ada data ditemukan'), 1, 1, 'C');
}

// ── Tanda Tangan ──
$pdf->Ln(8);
$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(60, 60, 60);
$pdf->Cell(0, 5, u('Mengetahui, Administrator'), 0, 1, 'R');
$pdf->Ln(14);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 5, u($_SESSION['username']), 0, 1, 'R');

// ── Output sebagai download ──
$filename = 'Laporan_Pengaduan_' . date('Ymd_His') . '.pdf';
$pdf->Output('D', $filename);
exit;
