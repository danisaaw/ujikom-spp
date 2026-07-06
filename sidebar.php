<style>
    .sidebar {
        width: 250px;
        min-height: 100vh;
        background: linear-gradient(180deg, #166534, #14532d);
        position: fixed;
        top: 0;
        left: 0;
        overflow: hidden;
    }

    .sidebar h2 {
        color: #fff;
        text-align: center;
        padding: 25px 15px;
        border-bottom: 1px solid rgba(255, 255, 255, .15);
        font-size: 24px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .sidebar a {
        display: block;
        color: #dcfce7;
        text-decoration: none;
        padding: 15px 25px;
        transition: .3s;
        font-size: 15px;
        font-weight: 500;
    }

    .sidebar a:hover {
        background: rgba(255, 255, 255, .12);
        padding-left: 35px;
        color: #fff;
    }

    .sidebar a.active {
        background: rgba(255, 255, 255, .18);
        color: #fff;
        border-left: 5px solid #bbf7d0;
    }
</style>

<div class="sidebar">

    <h2>Panel Admin</h2>

    <a href="index.php">Dashboard</a>

    <a href="data_kelas.php">Data Kelas</a>

    <a href="data_spp.php">Data SPP</a>

    <a href="data_siswa.php">Data Siswa</a>

    <a href="data_petugas.php">Data Petugas</a>

    <a href="data_pembayaran.php">Pembayaran</a>

    <a href="cek_pembayaran.php">Cek Pembayaran</a>

    <a href="logout.php"
        class="logout"
        onclick="return confirm('Apakah Anda yakin ingin logout?')">
        Logout
    </a>

</div>