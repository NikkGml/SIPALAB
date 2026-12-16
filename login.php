<?php
require __DIR__ . '/includes/functions.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: /dashboard.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $message = 'Username dan password wajib diisi.';
    } else {
        $stmt = $conn->prepare('SELECT id, username, password, nama_lengkap, role FROM users WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            setAuthSession($user);
            header('Location: /dashboard.php');
            exit;
        }

        $message = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nahida x SIPALAB - Sistem Informasi Peminjaman Alat Laboratorium Komputer</title>
    <link rel="stylesheet" href="/assets/css/nahida-theme.css">
    <link rel="shortcut icon" href="/assets/images/nahidaimut.png" type="image/png">
</head>
<body class="nahida-body">
    <!-- Ambient Background Lighting & Watermark -->
    <div class="ambient-bg"></div>
    <div class="watermark-art"></div>

    <div class="page-container">
        <!-- Top Navigation Bar -->
        <header class="top-navbar">
            <div class="nav-left">
                <a href="/login.php" class="brand-wrapper" title="SIPALAB Portal">
                    <img src="/assets/images/nahidaimut.png" alt="Nahida Logo" class="brand-avatar">
                    <div class="brand-logo-text">
                        <span class="brand-logo-badge">SIPALAB</span>
                    </div>
                </a>
            </div>
        </header>

        <!-- Main Hero Grid -->
        <main class="hero-content">
            <!-- Left Hero: Typography, Description & Integrated Login -->
            <section class="hero-left">
                <div class="hero-title-group">
                    <h1 class="hero-main-title">
                        <span class="title-primary">
                            Nahida
                            <span class="title-badge-dot" title="Dendro Archon">?</span>
                        </span>
                    </h1>
                </div>

                <p class="hero-description">
                    Kelola dan pantau peminjaman inventaris alat laboratorium secara mudah, cepat, dan terintegrasi melalui portal cerdas SIPALAB bersama Nahida.
                </p>

                <?php if ($message !== ''): ?>
                    <div class="nahida-alert" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <span><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                <?php endif; ?>

                <!-- Seamless Minimalist Login Form -->
                <form method="POST" action="/login.php" class="login-form-wrapper" autocomplete="off">
                    <div class="login-form-row">
                        <div class="input-field-wrap">
                            <svg class="field-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <input type="text" id="username" name="username" placeholder="Username" required autofocus>
                        </div>

                        <div class="input-field-wrap">
                            <svg class="field-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                            <input type="password" id="password" name="password" placeholder="Password" required>
                        </div>
                    </div>

                    <div class="form-actions-row">
                        <button type="submit" class="btn-pill-green" id="loginBtn" title="Klik untuk Masuk ke Sistem (Login)">
                            <span>Login</span>
                        </button>

                        <div class="role-logo-group">
                            <button type="button" class="btn-square-green active" id="btnRoleAdmin" title="Akun Administrator (admin / admin123)" onclick="autoFillRole('admin')">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="7.5" cy="15.5" r="5.5"></circle>
                                    <path d="m21 2-9.6 9.6"></path>
                                    <path d="m15.5 7.5 3 3"></path>
                                </svg>
                            </button>

                            <button type="button" class="btn-square-green" id="btnRolePetugas" title="Akun Petugas Lab (petugas / petugas123)" onclick="autoFillRole('petugas')">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="8.5" cy="7" r="4"></circle>
                                    <polyline points="17 11 19 13 23 9"></polyline>
                                </svg>
                            </button>
                        </div>

                        <div class="tag-archon">
                            <span class="tag-grey">young</span>
                            <span class="tag-green">archon</span>
                        </div>
                    </div>
                </form>

                <!-- Aranara Companion Widget -->
                <div class="aranara-widget" onclick="aranaraSpeak()" title="Klik Aranara untuk mendengar pesan!">
                    <div class="aranara-avatar-wrap">
                        <img src="/assets/images/aranara.png" alt="Aranara Companion" class="aranara-img">
                    </div>
                    <div class="aranara-bubble">
                        <span class="aranara-name">Aranara &bull; Penjaga Lab</span>
                        <p class="aranara-text" id="aranaraQuote">"Nara cerdas selalu tertib mencatat alat lab! 🌱"</p>
                    </div>
                </div>
            </section>

            <!-- Right Hero: Showcase Card & Overlapping Nahida Illustration -->
            <section class="hero-right">
                <div class="showcase-container">
                    <!-- Sage Green Backdrop Card -->
                    <div class="backdrop-green-card">
                        <div class="card-leaf-ornament"></div>
                        <div class="card-lines-pattern"></div>
                    </div>

                    <!-- Floating Hydro Fungus Badge -->
                    <div class="floating-fungus-badge">
                        <img src="/assets/images/hydro_fungus.png" alt="Floating Hydro Fungus" class="fungus-chibi-img">
                        <div class="fungus-badge-info">
                            <span class="fungus-title">FUNGUS</span>
                            <span class="fungus-sub">floating hydro fungus</span>
                        </div>
                    </div>

                    <!-- Floating li Dark Badge -->
                    <div class="floating-kusanali-badge">
                        <div class="kusanali-top">
                            <span>October 27, 2022</span>
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                            </svg>
                        </div>
                        <span class="kusanali-name">KUSANALI</span>
                    </div>

                    <!-- Floating Circle 01 Badge -->
                    <div class="floating-circle-badge">
                        <span>01.</span>
                    </div>

                    <!-- Nahida Character Illustration overlapping out of card -->
                    <div class="character-image-wrapper">
                        <img src="/assets/images/nahida_hero.png" alt="Nahida" class="character-art">
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Separated Glowing Dendro VFX Elements -->
    <div class="dendro-vfx dendro-vfx-flower" aria-hidden="true">
        <img src="/assets/images/dendro_flower.png" alt="Dendro Flower">
    </div>
    <div class="dendro-vfx dendro-vfx-leaf" aria-hidden="true">
        <img src="/assets/images/dendro_leaf.png" alt="Dendro Leaf">
    </div>
    <div class="dendro-vfx dendro-vfx-star" aria-hidden="true">
        <img src="/assets/images/dendro_star.png" alt="Dendro Star">
    </div>

    <script>
        function autoFillRole(role) {
            const adminBtn = document.getElementById('btnRoleAdmin');
            const petugasBtn = document.getElementById('btnRolePetugas');
            const usernameInput = document.getElementById('username');
            const passwordInput = document.getElementById('password');

            let clickedBtn = adminBtn;

            if (role === 'petugas') {
                usernameInput.value = 'petugas';
                passwordInput.value = 'petugas123';
                petugasBtn?.classList.add('active');
                adminBtn?.classList.remove('active');
                clickedBtn = petugasBtn;
            } else {
                usernameInput.value = 'admin';
                passwordInput.value = 'admin123';
                adminBtn?.classList.add('active');
                petugasBtn?.classList.remove('active');
                clickedBtn = adminBtn;
            }

            if (clickedBtn) {
                clickedBtn.style.transform = 'scale(1.18) rotate(8deg)';
                setTimeout(() => { clickedBtn.style.transform = ''; }, 320);
            }

            usernameInput.style.backgroundColor = '#eefbf0';
            passwordInput.style.backgroundColor = '#eefbf0';

            setTimeout(() => {
                usernameInput.style.backgroundColor = '';
                passwordInput.style.backgroundColor = '';
            }, 400);
        }

        function autoFillCredentials() {
            const usernameInput = document.getElementById('username');
            if (usernameInput.value.trim() === 'admin') {
                autoFillRole('petugas');
            } else {
                autoFillRole('admin');
            }
        }

        const aranaraQuotes = [
            '"Nara cerdas selalu tertib mencatat alat lab! 🌱"',
            '"Semoga kebijaksanaan Nahida menyertai risetmu! ✨"',
            '"Kembalikan alat tepat waktu ya, Nara! 🍃"',
            '"Aranara senang melihat Nara belajar di lab! 🍀"'
        ];
        let quoteIndex = 0;
        function aranaraSpeak() {
            quoteIndex = (quoteIndex + 1) % aranaraQuotes.length;
            const quoteEl = document.getElementById('aranaraQuote');
            const widget = document.querySelector('.aranara-widget');
            widget.style.transform = 'scale(1.04) translateY(-3px)';
            quoteEl.style.opacity = '0';
            setTimeout(() => {
                quoteEl.textContent = aranaraQuotes[quoteIndex];
                quoteEl.style.opacity = '1';
                widget.style.transform = '';
            }, 180);
        }
    </script>
</body>
</html>
