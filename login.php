<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kasir</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg-deep: #0a1f0d;
            --bg-mid: #123a17;
            --accent: #34d058;
            --accent-dark: #1a7a30;
            --accent-glow: rgba(52, 208, 88, 0.35);
            --card-bg: rgba(255, 255, 255, 0.06);
            --card-border: rgba(255, 255, 255, 0.1);
            --text-primary: #f0fdf4;
            --text-muted: rgba(240, 253, 244, 0.5);
            --input-bg: rgba(255, 255, 255, 0.07);
            --input-border: rgba(255, 255, 255, 0.12);
            --input-focus: rgba(52, 208, 88, 0.4);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-deep);
            height: 100vh;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* === LAYERED BACKGROUND === */
        .bg-layer {
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 80%, rgba(26, 122, 48, 0.5) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 80% 20%, rgba(52, 208, 88, 0.2) 0%, transparent 55%),
                radial-gradient(ellipse 90% 70% at 50% 50%, rgba(18, 58, 23, 0.9) 0%, transparent 70%),
                var(--bg-deep);
        }

        /* === GRID PATTERN === */
        .grid-pattern {
            position: fixed;
            inset: 0;
            z-index: 1;
            background-image:
                linear-gradient(rgba(52, 208, 88, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(52, 208, 88, 0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            mask-image: radial-gradient(ellipse 50% 50% at 50% 50%, black 20%, transparent 70%);
            -webkit-mask-image: radial-gradient(ellipse 50% 50% at 50% 50%, black 20%, transparent 70%);
        }

        /* === FLOATING ORBS === */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 1;
            animation: orbFloat 12s ease-in-out infinite alternate;
        }
        .orb-1 {
            width: 300px; height: 300px;
            background: rgba(52, 208, 88, 0.15);
            top: -80px; left: -60px;
            animation-duration: 14s;
        }
        .orb-2 {
            width: 250px; height: 250px;
            background: rgba(26, 122, 48, 0.2);
            bottom: -50px; right: -40px;
            animation-duration: 10s;
            animation-delay: -4s;
        }
        .orb-3 {
            width: 180px; height: 180px;
            background: rgba(52, 208, 88, 0.1);
            top: 40%; right: 15%;
            animation-duration: 16s;
            animation-delay: -8s;
        }

        @keyframes orbFloat {
            0%   { transform: translate(0, 0) scale(1); }
            50%  { transform: translate(30px, -20px) scale(1.08); }
            100% { transform: translate(-20px, 30px) scale(0.95); }
        }

        /* === PARTICLES === */
        .particles {
            position: fixed;
            inset: 0;
            z-index: 2;
            pointer-events: none;
        }
        .particle {
            position: absolute;
            width: 3px; height: 3px;
            background: var(--accent);
            border-radius: 50%;
            opacity: 0;
            animation: particleRise linear infinite;
        }

        @keyframes particleRise {
            0%   { opacity: 0; transform: translateY(0) scale(0.5); }
            15%  { opacity: 0.6; }
            85%  { opacity: 0.3; }
            100% { opacity: 0; transform: translateY(-100vh) scale(0); }
        }

        /* === MAIN CARD === */
        .login-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 420px;
            padding: 0 20px;
            animation: cardEnter 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
        }

        @keyframes cardEnter {
            0%   { opacity: 0; transform: translateY(40px) scale(0.96); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }

        .card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 40px 36px;
            backdrop-filter: blur(40px) saturate(1.4);
            -webkit-backdrop-filter: blur(40px) saturate(1.4);
            box-shadow:
                0 0 0 1px rgba(255,255,255,0.04) inset,
                0 30px 60px -15px rgba(0,0,0,0.5),
                0 0 120px -40px var(--accent-glow);
            position: relative;
            overflow: hidden;
        }

        /* Garis aksen atas card */
        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 36px; right: 36px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--accent), transparent);
            border-radius: 2px;
            opacity: 0.7;
        }

        /* === LOGO / ICON === */
        .logo-container {
            width: 64px; height: 64px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow:
                0 8px 24px -4px rgba(52, 208, 88, 0.35),
                0 0 0 1px rgba(255,255,255,0.1) inset;
            animation: logoPulse 3s ease-in-out infinite;
        }

        @keyframes logoPulse {
            0%, 100% { box-shadow: 0 8px 24px -4px rgba(52, 208, 88, 0.35), 0 0 0 1px rgba(255,255,255,0.1) inset; }
            50%      { box-shadow: 0 8px 32px -2px rgba(52, 208, 88, 0.5), 0 0 0 1px rgba(255,255,255,0.15) inset; }
        }

        .logo-container i {
            color: #fff;
            width: 30px; height: 30px;
        }

        .card-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-primary);
            text-align: center;
            letter-spacing: -0.5px;
            margin-bottom: 4px;
        }

        .card-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            text-align: center;
            font-weight: 400;
            margin-bottom: 32px;
        }

        /* === FORM === */
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: rgba(240, 253, 244, 0.65);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper .input-icon {
            position: absolute;
            left: 14px;
            color: var(--text-muted);
            width: 18px; height: 18px;
            pointer-events: none;
            transition: color 0.3s;
        }

        .input-wrapper input {
            width: 100%;
            padding: 13px 14px 13px 44px;
            background: var(--input-bg);
            border: 1.5px solid var(--input-border);
            border-radius: 12px;
            color: var(--text-primary);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            font-weight: 500;
            outline: none;
            transition: all 0.3s ease;
        }

        .input-wrapper input::placeholder {
            color: rgba(240, 253, 244, 0.25);
            font-weight: 400;
        }

        .input-wrapper input:focus {
            border-color: var(--accent);
            background: rgba(52, 208, 88, 0.06);
            box-shadow: 0 0 0 4px var(--input-focus), 0 0 20px -6px rgba(52, 208, 88, 0.2);
        }

        .input-wrapper input:focus ~ .input-icon,
        .input-wrapper input:focus + .input-icon {
            color: var(--accent);
        }

        /* Posisikan icon di depan input agar selector sibling bekerja */
        .input-wrapper .input-icon {
            z-index: 2;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 4px;
            display: flex;
            align-items: center;
            transition: color 0.2s;
            z-index: 2;
        }
        .toggle-password:hover {
            color: var(--accent);
        }
        .toggle-password i {
            width: 18px; height: 18px;
        }

        /* === REMEMBER ME === */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .checkbox-wrapper input[type="checkbox"] {
            display: none;
        }

        .custom-checkbox {
            width: 18px; height: 18px;
            border: 1.5px solid var(--input-border);
            border-radius: 5px;
            background: var(--input-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.25s;
            flex-shrink: 0;
        }

        .custom-checkbox svg {
            width: 12px; height: 12px;
            stroke: #fff;
            stroke-width: 3;
            opacity: 0;
            transform: scale(0.5);
            transition: all 0.25s;
        }

        .checkbox-wrapper input:checked + .custom-checkbox {
            background: var(--accent);
            border-color: var(--accent);
        }

        .checkbox-wrapper input:checked + .custom-checkbox svg {
            opacity: 1;
            transform: scale(1);
        }

        .checkbox-label {
            font-size: 13px;
            color: var(--text-muted);
            user-select: none;
        }

        .forgot-link {
            font-size: 13px;
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.2s;
        }
        .forgot-link:hover {
            opacity: 0.75;
        }

        /* === BUTTON === */
        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            color: #fff;
            border: none;
            border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15), transparent 60%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 32px -6px rgba(52, 208, 88, 0.45), 0 0 0 1px rgba(52, 208, 88, 0.2) inset;
        }
        .btn-login:hover::before {
            opacity: 1;
        }

        .btn-login:active {
            transform: translateY(0);
            box-shadow: 0 4px 12px -2px rgba(52, 208, 88, 0.3);
        }

        .btn-login .btn-text {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-login .btn-text i {
            width: 18px; height: 18px;
            transition: transform 0.3s;
        }

        .btn-login:hover .btn-text i {
            transform: translateX(3px);
        }

        /* === DIVIDER === */
        .divider {
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 24px 0;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--input-border);
        }
        .divider span {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 500;
        }

        /* === FOOTER TEXT === */
        .card-footer-text {
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
        }
        .card-footer-text a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.2s;
        }
        .card-footer-text a:hover {
            opacity: 0.75;
        }

        /* === TOAST === */
        .toast-container {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .toast {
            background: rgba(30, 60, 35, 0.95);
            border: 1px solid var(--accent);
            color: var(--text-primary);
            padding: 14px 20px;
            border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            backdrop-filter: blur(20px);
            box-shadow: 0 12px 40px -10px rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            gap: 10px;
            animation: toastIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .toast.error {
            border-color: #f87171;
            background: rgba(60, 20, 20, 0.95);
        }
        .toast i { width: 18px; height: 18px; flex-shrink: 0; }

        @keyframes toastIn {
            0%   { opacity: 0; transform: translateX(40px) scale(0.95); }
            100% { opacity: 1; transform: translateX(0) scale(1); }
        }
        @keyframes toastOut {
            0%   { opacity: 1; transform: translateX(0) scale(1); }
            100% { opacity: 0; transform: translateX(40px) scale(0.95); }
        }

        /* === LOADING SPINNER === */
        .spinner {
            width: 18px; height: 18px;
            border: 2.5px solid rgba(255,255,255,0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* === RESPONSIVE === */
        @media (max-width: 480px) {
            .card {
                padding: 32px 24px;
                border-radius: 16px;
            }
            .card-title { font-size: 20px; }
        }

        /* === REDUCED MOTION === */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>

    <!-- Background layers -->
    <div class="bg-layer"></div>
    <div class="grid-pattern"></div>

    <!-- Floating orbs -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <!-- Partikel -->
    <div class="particles" id="particles"></div>

    <!-- Toast container -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- Login Card -->
    <div class="login-wrapper">
        <div class="card">
            <div class="logo-container">
                <i data-lucide="store"></i>
            </div>

            <h1 class="card-title">Kasir Mini</h1>
            <p class="card-subtitle">Masuk ke panel kasir Anda</p>

            <form method="POST" action="proses_login.php">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <i data-lucide="user" class="input-icon"></i>
                        <input type="text" id="username" name="username" placeholder="Masukkan username" required autocomplete="username">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i data-lucide="lock" class="input-icon"></i>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
                        <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan password">
                            <i data-lucide="eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox-wrapper">
                        <input type="checkbox" id="remember">
                        <span class="custom-checkbox">
                            <svg viewBox="0 0 12 12" fill="none"><polyline points="2 6 5 9 10 3"/></svg>
                        </span>
                        <span class="checkbox-label">Ingat saya</span>
                    </label>
                    <a href="#" class="forgot-link" id="forgotLink">Lupa password?</a>
                </div>

                <button type="submit" class="btn-login" id="btnLogin">
                    <span class="btn-text" id="btnContent">
                        Masuk
                        <i data-lucide="arrow-right"></i>
                    </span>
                </button>
            </form>

            <div class="divider">
                <span>Info</span>
            </div>

            <p class="card-footer-text">
                Demo: <strong style="color:var(--text-primary)">admin</strong> / <strong style="color:var(--text-primary)">admin123</strong>
            </p>
        </div>
    </div>

    <script>
        // Inisialisasi ikon Lucide
        lucide.createIcons();

        // === PARTIKEL BACKGROUND ===
        (function initParticles() {
            const container = document.getElementById('particles');
            const count = 20;
            for (let i = 0; i < count; i++) {
                const p = document.createElement('div');
                p.className = 'particle';
                p.style.left = Math.random() * 100 + '%';
                p.style.bottom = '-10px';
                p.style.width = (2 + Math.random() * 3) + 'px';
                p.style.height = p.style.width;
                p.style.animationDuration = (8 + Math.random() * 14) + 's';
                p.style.animationDelay = (Math.random() * 12) + 's';
                container.appendChild(p);
            }
        })();

        // === TOGGLE PASSWORD ===
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        let passwordVisible = false;

        toggleBtn.addEventListener('click', function () {
            passwordVisible = !passwordVisible;
            passwordInput.type = passwordVisible ? 'text' : 'password';
            // Ganti ikon
            const icon = this.querySelector('i');
            icon.setAttribute('data-lucide', passwordVisible ? 'eye-off' : 'eye');
            lucide.createIcons();
        });

        // === TOAST SYSTEM ===
        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = 'toast' + (type === 'error' ? ' error' : '');
            const iconName = type === 'error' ? 'alert-circle' : 'check-circle';
            toast.innerHTML = `<i data-lucide="${iconName}"></i><span>${message}</span>`;
            container.appendChild(toast);
            lucide.createIcons();

            setTimeout(() => {
                toast.style.animation = 'toastOut 0.3s ease forwards';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // === FORM SUBMIT ===
        const loginForm = document.getElementById('loginForm');
        const btnLogin = document.getElementById('btnLogin');
        const btnContent = document.getElementById('btnContent');

        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();

            // Validasi kosong
            if (!username || !password) {
                showToast('Username dan password wajib diisi.', 'error');
                return;
            }

            // Simulasi loading
            btnLogin.disabled = true;
            btnContent.innerHTML = '<div class="spinner"></div> Memproses...';

            setTimeout(() => {
                // Kredensial demo
                if (username === 'admin' && password === '123') {
                    showToast('Login berhasil! Mengalihkan...', 'success');
                    btnContent.innerHTML = '<i data-lucide="check" style="width:18px;height:18px"></i> Berhasil';
                    lucide.createIcons();

                    // Redirect simulasi
                    setTimeout(() => {
                        showToast('Ini hanya demo. Halaman tujuan tidak tersedia.', 'error');
                        resetButton();
                    }, 2000);
                } else {
                    showToast('Username atau password salah.', 'error');
                    resetButton();

                    // Efek shake pada card
                    const card = document.querySelector('.card');
                    card.style.animation = 'none';
                    card.offsetHeight; // reflow
                    card.style.animation = 'shake 0.4s ease';
                }
            }, 1500);
        });

        function resetButton() {
            btnLogin.disabled = false;
            btnContent.innerHTML = 'Masuk <i data-lucide="arrow-right"></i>';
            lucide.createIcons();
        }

        // === LUPA PASSWORD ===
        document.getElementById('forgotLink').addEventListener('click', function (e) {
            e.preventDefault();
            showToast('Hubungi administrator untuk reset password.', 'error');
        });

        // === FOCUS ICON HIGHLIGHT (CSS selector fix) ===
        document.querySelectorAll('.input-wrapper input').forEach(input => {
            const icon = input.parentElement.querySelector('.input-icon');
            if (icon) {
                input.addEventListener('focus', () => icon.style.color = 'var(--accent)');
                input.addEventListener('blur', () => icon.style.color = '');
            }
        });

        // Shake animation (ditambahkan via JS)
        const shakeStyle = document.createElement('style');
        shakeStyle.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                20% { transform: translateX(-8px); }
                40% { transform: translateX(8px); }
                60% { transform: translateX(-5px); }
                80% { transform: translateX(5px); }
            }
        `;
        document.head.appendChild(shakeStyle);
    </script>

</body>
</html>