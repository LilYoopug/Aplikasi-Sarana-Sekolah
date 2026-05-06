</div>


<nav class="bottom-nav">
    <a href="dashboard.php" class="<?= $current_page=='dashboard.php'?'active':'' ?>">
        <i class="bi bi-house<?= $current_page=='dashboard.php'?'-fill':'' ?>"></i>
        Beranda
    </a>
    <a href="histori.php" class="<?= $current_page=='histori.php'?'active':'' ?>">
        <i class="bi bi-clock-history"></i>
        Riwayat
    </a>
    <a href="submit_aspirasi.php" class="nav-fab">
        <i class="bi bi-plus"></i>
    </a>
    <a href="../logout.php">
        <i class="bi bi-box-arrow-right"></i>
        Keluar
    </a>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    window.addEventListener('pageshow', function(e) {
        if (e.persisted) window.location.reload();
    });
</script>
</body>
</html>
