<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal PPLG - SMKN 4 Tasikmalaya</title>
    
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="https://cloudflare.com">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f4f6f9;
            color: #333;
            min-height: 100vh;
        }

        /* ================= HALAMAN LOGIN ================= */
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #6baae3 0%, #a4cff4 100%);
            padding: 20px;
        }

        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 400px;
            padding: 40px 35px;
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
            text-align: center;
            animation: fadeIn 0.4s ease;
        }

        .login-logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-bottom: 12px;
        }

        .login-card h2 {
            font-size: 20px;
            font-weight: 700;
            color: #1e3a5f;
            margin-bottom: 4px;
        }

        .login-card p {
            font-size: 13px;
            color: #666;
            margin-bottom: 25px;
        }

        .input-group {
            text-align: left;
            margin-bottom: 16px;
        }

        .input-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #333;
        }

        .input-field {
            display: flex;
            align-items: center;
            background: #f1f4f8;
            border: 1px solid #d0d7de;
            border-radius: 8px;
            padding: 10px 14px;
        }

        .input-field i {
            color: #666;
            margin-right: 10px;
        }

        .input-field input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            font-size: 13.5px;
            color: #222;
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #4a90e2, #6baae3);
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.2s;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #357abd, #5899d6);
            transform: translateY(-1px);
        }

        .error-msg {
            color: #d9534f;
            font-size: 12.5px;
            margin-bottom: 12px;
            display: none;
        }

        /* ================= LAYOUT DASHBOARD ================= */
        .app-container {
            display: none; /* Disembunyikan sebelum login */
            min-height: 100vh;
            width: 100%;
        }

        .sidebar {
            width: 240px;
            background-color: #ffffff;
            border-right: 1px solid #e0e0e0;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px 20px;
            flex-shrink: 0;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 40px;
        }

        .school-logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
            margin: 0 auto 10px;
            display: block;
        }

        .school-name {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.3;
            color: #222;
            text-transform: uppercase;
        }

        .nav-menu {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 15px;
            flex: 1;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #444;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.2s;
        }

        .nav-item i {
            font-size: 18px;
            width: 22px;
            text-align: center;
            color: #666;
        }

        .nav-btn {
            flex: 1;
            background-color: #e2e2e2;
            padding: 10px 16px;
            border-radius: 6px;
            text-align: center;
            transition: 0.2s;
        }

        .nav-item:hover .nav-btn,
        .nav-item.active .nav-btn {
            background-color: #7ab5e8;
            color: #fff;
            font-weight: 600;
        }

        .nav-item:hover i,
        .nav-item.active i {
            color: #4a90e2;
        }

        .logout-item .nav-btn {
            background-color: #fde8e8;
            color: #d9534f;
        }

        .logout-item:hover .nav-btn {
            background-color: #d9534f;
            color: #fff;
        }

        .logout-item i {
            color: #d9534f;
        }

        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            background-color: #ffffff;
        }

        .topbar {
            height: 75px;
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #f0f0f0;
        }

        .search-bar {
            flex: 1;
            max-width: 750px;
            background-color: #e5e5e5;
            height: 36px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            padding: 0 15px;
        }

        .search-bar i {
            color: #777;
            font-size: 14px;
            margin-right: 10px;
        }

        .search-bar input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            font-size: 13px;
            color: #333;
        }

        .topbar-icons {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-left: 20px;
        }

        .topbar-icons i {
            font-size: 18px;
            color: #444;
            cursor: pointer;
        }

        .topbar-icons .profile-icon {
            color: #d9534f;
        }

        .content-area {
            padding: 30px 40px;
            flex: 1;
        }

        .page-section {
            display: none;
            animation: fadeIn 0.3s ease-in-out;
        }

        .page-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .banner {
            border-radius: 10px;
            padding: 35px 45px;
            margin-bottom: 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .banner-dashboard {
            background: linear-gradient(135deg, #6baae3 0%, #8ec2f0 100%);
            color: white;
        }

        .banner-dashboard h1 {
            font-size: 28px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 8px;
        }

        .banner-dashboard p {
            font-size: 13px;
            opacity: 0.95;
        }

        .banner-icon {
            font-size: 85px;
            color: #1e3a5f;
        }

        .banner-light {
            background-color: #a4cff4;
            border: 1px solid #7ab5e8;
            color: #fff;
            justify-content: flex-start;
            gap: 25px;
        }

        .banner-light i {
            font-size: 55px;
            color: #fff;
        }

        .banner-light h1 {
            font-size: 28px;
            font-weight: 700;
        }

        .banner-profil {
            background-color: #a4cff4;
            border: 1px solid #7ab5e8;
            justify-content: flex-start;
            gap: 40px;
        }

        .banner-profil .text-group h1 {
            color: #111;
            font-size: 26px;
            font-weight: 700;
        }

        .banner-profil .text-group p {
            color: #fff;
            font-size: 13px;
            font-weight: 500;
        }

        .dashboard-info {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .school-photo {
            width: 48%;
            height: 240px;
            border-radius: 12px;
            object-fit: cover;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .school-desc {
            width: 52%;
            font-size: 14px;
            line-height: 1.7;
            color: #333;
            text-align: justify;
        }

        .guru-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px 30px;
        }

        .guru-card {
            background-color: #f8f9fa;
            border: 1px solid #b0b0b0;
            border-radius: 6px;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            transition: 0.2s;
        }

        .guru-card:hover {
        .guru-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .guru-avatar {
            width: 42px;
            height: 42px;
            background-color: #dcdcdc;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #555;
        }

        .guru-info h4 {
            font-size: 14px;
            font-weight: 600;
            color: #222;
        }

        .guru-info span {
            font-size: 12px;
            color: #666;
        }

        .profil-box {
            background-color: #f5f5f5;
            border: 1px solid #a0a0a0;
            border-radius: 6px;
            padding: 18px 22px;
            margin-bottom: 22px;
        }

        .profil-box h3 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #111;
        }

        .profil-box p {
            font-size: 13.5px;
            line-height: 1.6;
            color: #333;
        }
    </style>
</head>
<body>

    <!-- HALAMAN LOGIN -->
    <div id="loginPage" class="login-wrapper">
        <div class="login-card">
            <img src="<?php echo e(asset('images/logo sekolah.jpg')); ?>" alt="Logo SMKN 4 Tasikmalaya" class="login-logo">
            <h2>SMKN 4 TASIKMALAYA</h2>
            <p>Portal Jurusan PPLG — Silakan Login</p>

            <div id="loginError" class="error-msg">Username dan password tidak boleh kosong!</div>

            <form onsubmit="handleLogin(event)">
                <div class="input-group">
                    <label>Username / NIS</label>
                    <div class="input-field">
                        <i class="fas fa-user"></i>
                        <input type="text" id="username" placeholder="Masukkan username (contoh: admin)" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <div class="input-field">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" placeholder="Masukkan password" required>
                    </div>
                </div>

                <button type="submit" class="btn-login">Masuk ke Portal</button>
            </form>
        </div>
    </div>

    <!-- HALAMAN UTAMA (SETELAH LOGIN) -->
    <div id="appPage" class="app-container">
        <aside class="sidebar">
            <div class="logo-container">
                <img src="<?php echo e(asset('images/logo sekolah.jpg')); ?>" alt="Logo SMKN 4 Tasikmalaya" class="school-logo">
                <div class="school-name">SMKN 4<br>TASIKMALAYA</div>
            </div>

            <nav class="nav-menu">
                <div class="nav-item active" onclick="switchPage('dashboard', this)">
                    <i class="fas fa-home"></i>
                    <div class="nav-btn">Dashboard</div>
                </div>
                <div class="nav-item" onclick="switchPage('guru', this)">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <div class="nav-btn">Data Guru</div>
                </div>
                <div class="nav-item" onclick="switchPage('profil', this)">
                    <i class="fas fa-user"></i>
                    <div class="nav-btn">Profil</div>
                </div>
                <div class="nav-item logout-item" onclick="handleLogout()" style="margin-top: auto;">
                    <i class="fas fa-sign-out-alt"></i>
                    <div class="nav-btn">Keluar</div>
                </div>
            </nav>
        </aside>

        <div class="main-wrapper">
            <header class="topbar">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" onkeyup="filterGuru()" placeholder="Cari informasi jurusan atau nama guru...">
                </div>
                <div class="topbar-icons">
                    <i class="far fa-bell" title="Notifikasi"></i>
                    <i class="fas fa-user-circle profile-icon" title="Akun"></i>
                </div>
            </header>

            <main class="content-area">
                <!-- DASHBOARD -->
                <section id="page-dashboard" class="page-section active">
                    <div class="banner banner-dashboard">
                        <div>
                            <h1>Selamat Datang Di<br>Jurusan PPLG</h1>
                            <p>Pengembangan Perangkat Lunak dan Gim</p>
                        </div>
                        <i class="fas fa-laptop-code banner-icon"></i>
                    </div>

                    <div class="dashboard-info">
                        <img src="<?php echo e(asset('images/gedung.jpg')); ?>" alt="Gedung SMKN 4 Tasikmalaya" class="school-photo">
                        <div class="school-desc">
                            <strong>PPLG (Pengembangan Perangkat Lunak dan Gim)</strong> adalah jurusan yang berfokus pada pengembangan perangkat lunak, aplikasi, dan game, serta menyiapkan siswa untuk berkarya di dunia teknologi dan industri kreatif.
                        </div>
                    </div>
                </section>

                <!-- DATA GURU -->
                <section id="page-guru" class="page-section">
                    <div class="banner banner-light">
                        <i class="fas fa-users"></i>
                        <div>
                            <h1>Data Guru</h1>
                            <p>Daftar Pengajar Jurusan PPLG</p>
                        </div>
                    </div>

                    <?php
                        $daftarGuru = [
                            ['nama' => 'Ahmad Fauzi, M.Kom', 'jabatan' => 'Guru Produktif PPLG'],
                            ['nama' => 'Putri Lestari, S.Kom', 'jabatan' => 'Guru Produktif PPLG'],
                            ['nama' => 'Kurnia, S.Kom', 'jabatan' => 'Guru Produktif PPLG'],
                            ['nama' => 'Rina, S.Kom', 'jabatan' => 'Guru Produktif PPLG'],
                            ['nama' => 'Dede, S.Kom', 'jabatan' => 'Guru Produktif PPLG'],
                        ];
                    ?>

                    <div class="guru-grid" id="guruList">
                        <?php $__currentLoopData = $daftarGuru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="guru-card">
                                <div class="guru-left">
                                    <div class="guru-avatar"><i class="fas fa-user"></i></div>
                                    <div class="guru-info">
                                        <h4><?php echo e($guru['nama']); ?></h4>
                                        <span><?php echo e($guru['jabatan']); ?></span>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right guru-arrow"></i>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </section>

                <!-- PROFIL -->
                <section id="page-profil" class="page-section">
                    <div class="banner banner-profil">
                        <i class="fas fa-laptop banner-icon"></i>
                        <div class="text-group">
                            <h1>PPLG</h1>
                            <p>Pengembangan Perangkat Lunak dan Gim</p>
                        </div>
                    </div>

                    <div class="profil-box">
                        <h3>Tentang Jurusan</h3>
                        <p>
                            <strong>Pengembangan Perangkat Lunak dan Gim (PPLG)</strong><br>
                            PPLG merupakan salah satu kompetensi keahlian di SMKN 4 Tasikmalaya yang mempelajari bidang teknologi informasi, khususnya pengembangan perangkat lunak dan gim.
                        </p>
                    </div>

                    <div class="profil-box">
                        <h3>Visi SMKN 4 Tasikmalaya</h3>
                        <p>
                            Terwujudnya lulusan yang cerdas, aktif, kompetitif, adaptif, dan produktif berlandaskan iman dan takwa.
                        </p>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <script>
        function handleLogin(event) {
            event.preventDefault();
            const user = document.getElementById('username').value.trim();
            const pass = document.getElementById('password').value.trim();

            if (user !== '' && pass !== '') {
                document.getElementById('loginPage').style.display = 'none';
                document.getElementById('appPage').style.display = 'flex';
            } else {
                document.getElementById('loginError').style.display = 'block';
            }
        }

        function handleLogout() {
            document.getElementById('appPage').style.display = 'none';
            document.getElementById('loginPage').style.display = 'flex';
            document.getElementById('password').value = '';
        }

        function switchPage(pageId, element) {
            document.querySelectorAll('.page-section').forEach(sec => sec.classList.remove('active'));
            document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
            document.getElementById('page-' + pageId).classList.add('active');
            element.classList.add('active');
        }

        function filterGuru() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const cards = document.querySelectorAll('.guru-card');
            cards.forEach(card => {
                const name = card.querySelector('h4').innerText.toLowerCase();
                card.style.display = name.includes(input) ? 'flex' : 'none';
            });
        }
    </script>

</body>
</html>
<?php /**PATH C:\laragon\www\asas-april\resources\views/welcome.blade.php ENDPATH**/ ?>