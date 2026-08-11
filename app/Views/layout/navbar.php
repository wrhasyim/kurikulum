<!-- app/Views/layout/navbar.php -->
<style>
    /* Styling Dasar Navbar yang lebih modern */
    .navbar {
        background-color: #1a202c; /* Warna gelap elegan */
        padding: 0 30px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); /* Efek bayangan halus */
        height: 60px;
    }
    
    .navbar-brand {
        font-weight: 700;
        font-size: 18px;
        letter-spacing: 0.5px;
    }

    .navbar-menu {
        display: flex;
        align-items: center;
        height: 100%;
    }

    /* Gaya untuk tautan menu biasa */
    .navbar-menu a.nav-link {
        color: #e2e8f0;
        text-decoration: none;
        padding: 0 20px;
        font-size: 14px;
        font-weight: 500;
        height: 100%;
        display: flex;
        align-items: center;
        transition: background-color 0.3s, color 0.3s;
    }

    .navbar-menu a.nav-link:hover {
        background-color: #2d3748;
        color: #63b3ed; /* Aksen biru muda saat di-hover */
    }

    /* --- SISTEM DROPDOWN KALDIK --- */
    .dropdown {
        position: relative;
        height: 100%;
        display: flex;
        align-items: center;
    }

    /* Tombol utama pemicu dropdown */
    .dropdown .dropbtn {
        color: #e2e8f0;
        text-decoration: none;
        padding: 0 20px;
        font-size: 14px;
        font-weight: 500;
        height: 100%;
        display: flex;
        align-items: center;
        cursor: pointer;
        transition: background-color 0.3s, color 0.3s;
    }

    /* Kotak menu yang melayang di bawah */
    .dropdown-content {
        display: none; /* Sembunyikan secara bawaan */
        position: absolute;
        top: 60px; /* Jarak dari atas (sejajar dengan tinggi navbar) */
        left: 0;
        background-color: #ffffff;
        min-width: 220px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        border-radius: 0 0 8px 8px;
        overflow: hidden;
        z-index: 100; /* Pastikan selalu berada di paling depan */
        border: 1px solid #e2e8f0;
    }

    /* Tautan di dalam kotak dropdown */
    .dropdown-content a {
        color: #4a5568;
        padding: 12px 20px;
        text-decoration: none;
        display: block;
        font-size: 14px;
        border-bottom: 1px solid #f7fafc;
        transition: background-color 0.2s;
    }

    .dropdown-content a:last-child {
        border-bottom: none;
    }

    .dropdown-content a:hover {
        background-color: #ebf8ff; /* Biru sangat muda saat item dipilih */
        color: #2b6cb0;
        font-weight: 600;
    }

    /* Keajaiban Hover: Tampilkan kotak saat area dropdown disentuh */
    .dropdown:hover .dropdown-content {
        display: block;
    }
    .dropdown:hover .dropbtn {
        background-color: #2d3748;
        color: #63b3ed;
    }
</style>

<div class="navbar">
    <div class="navbar-brand">
        SMK Taruna Karya Mandiri
    </div>
    <div class="navbar-menu">
        
        <!-- Dropdown Menu Kaldik -->
        <div class="dropdown">
            <!-- Tambahkan simbol panah bawah (▾) agar user tahu ini dropdown -->
            <div class="dropbtn">Kaldik ▾</div>
            <div class="dropdown-content">
                <a href="?page=kaldik">Data Kegiatan (Input)</a>
                <a href="?page=kaldik_preview">Preview Kalender</a>
                <a href="?page=kaldik_rincian">Rincian ME & HE</a>
                <a href="?page=kaldik_export">Download PDF Kaldik</a>
            </div>
        </div>

        <!-- Menu Reguler Lainnya -->
        <a href="?page=mengajar" class="nav-link">Jadwal Mengajar</a>
        <a href="?page=piket" class="nav-link">Jadwal Piket</a>
        <a href="?page=pengaturan" class="nav-link">Pengaturan</a>
    </div>
</div>