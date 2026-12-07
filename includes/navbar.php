<nav>
    <h3>Sistem Informasi Akademik</h3>

    <ul>
        <?php if ($_SESSION['role'] == 'dosen') : ?>
            <li><a href="../dosen/index.php">Dashboard</a></li>
            <li><a href="../dosen/matakuliah.php">Mata Kuliah</a></li>
            <li><a href="../dosen/data_dosen.php">Data Dosen</a></li>
            <li><a href="../dosen/jadwal.php">Jadwal</a></li>
            <li><a href="../dosen/nilai_krs.php">Nilai KRS</a></li>

        <?php elseif ($_SESSION['role'] == 'akademik') : ?>
            <li><a href="../akademik/index.php">Dashboard</a></li>
            <li><a href="../akademik/mahasiswa.php">Data Mahasiswa</a></li>
            <li><a href="../akademik/registrasi.php">Registrasi</a></li>

        <?php elseif ($_SESSION['role'] == 'mahasiswa') : ?>
            <li><a href="../mahasiswa/index.php">Dashboard</a></li>
            <li><a href="../mahasiswa/registrasi_krs.php">Registrasi KRS</a></li>
            <li><a href="../mahasiswa/lihat_krs.php">Lihat KRS/KHS</a></li>
        <?php endif; ?>

        <li><a href="../auth/logout.php">Logout</a></li>
    </ul>
</nav>
