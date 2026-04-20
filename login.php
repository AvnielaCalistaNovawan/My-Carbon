<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Carbon Tracker — Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --g1: #022c1a;
            --g2: #034a28;
            --g3: #10b981;
            --g4: #34d399;
            --g5: #a7f3d0;
            --glass: rgba(255,255,255,0.06);
            --glass-border: rgba(52,211,153,0.18);
            --text: #f0fdf4;
            --muted: rgba(167,243,208,0.5);
        }

        html, body {
            height: 100%;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--g1);
            color: var(--text);
            overflow: hidden;
        }

        /* ─── CANVAS BG ─── */
        #bg-canvas {
            position: fixed; inset: 0; z-index: 0;
            width: 100%; height: 100%;
        }

        /* ─── NOISE GRAIN OVERLAY ─── */
        body::after {
            content: '';
            position: fixed; inset: 0; z-index: 1;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.035'/%3E%3C/svg%3E");
            pointer-events: none;
        }

        /* ─── LAYOUT ─── */
        .page-wrap {
            position: relative; z-index: 2;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ─── LEFT PANEL ─── */
        .left-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            position: relative;
        }

        .brand-mark {
            display: flex; align-items: center; gap: 14px;
            margin-bottom: 56px;
        }
        .brand-icon {
            width: 52px; height: 52px;
            background: linear-gradient(145deg, #0a3d2e, #065f46);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 0 1px rgba(52,211,153,0.25), 0 12px 32px rgba(0,0,0,0.4);
        }
        .brand-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.3rem; font-weight: 800;
            color: #fff; letter-spacing: 0px; line-height: 1.2;
        }
        .brand-name span { color: var(--g4); }
        .brand-sub {
            font-size: 9px; color: var(--muted);
            letter-spacing: 2.5px; text-transform: uppercase;
            margin-top: 3px; font-weight: 500;
        }

        .left-headline {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(2rem, 3.5vw, 3rem);
            font-weight: 800; line-height: 1.15;
            color: #fff; margin-bottom: 16px;
        }
        .left-headline .hi { color: var(--g4); }

        .left-desc {
            font-size: 15px; color: var(--muted);
            line-height: 1.7; max-width: 380px;
            margin-bottom: 40px;
        }

        .stat-pills {
            display: flex; gap: 12px; flex-wrap: wrap;
        }
        .stat-pill {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 999px;
            padding: 8px 18px;
            font-size: 13px; font-weight: 600;
            display: flex; align-items: center; gap: 8px;
            backdrop-filter: blur(8px);
        }
        .stat-pill .dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--g4);
            box-shadow: 0 0 8px var(--g4);
            animation: blink 1.8s ease-in-out infinite;
        }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }

        /* ─── RIGHT PANEL (FORM) ─── */
        .right-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 60px;
            position: relative;
        }

        /* Vertical divider */
        .right-panel::before {
            content: '';
            position: absolute; left: 0; top: 10%; bottom: 10%;
            width: 1px;
            background: linear-gradient(to bottom, transparent, rgba(52,211,153,0.2), transparent);
        }

        /* ─── FORM CARD ─── */
        .form-card {
            width: 100%; max-width: 420px;
            position: relative;
        }

        .form-header {
            margin-bottom: 32px;
        }
        .form-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.8rem; font-weight: 800;
            color: #fff; margin-bottom: 6px;
        }
        .form-subtitle {
            font-size: 14px; color: var(--muted);
        }
        .form-subtitle a {
            color: var(--g4); text-decoration: none; font-weight: 600;
            cursor: pointer; transition: opacity .2s;
        }
        .form-subtitle a:hover { opacity: 0.8; text-decoration: underline; }

        /* ─── FORM TOGGLE WRAPPER ─── */
        .forms-switcher {
            position: relative;
            overflow: hidden;
        }
        .form-panel {
            transition: transform 0.5s cubic-bezier(0.4,0,0.2,1), opacity 0.4s ease;
        }
        .form-panel.hidden-right {
            position: absolute; top: 0; left: 0; right: 0;
            transform: translateX(60px); opacity: 0; pointer-events: none;
        }
        .form-panel.hidden-left {
            position: absolute; top: 0; left: 0; right: 0;
            transform: translateX(-60px); opacity: 0; pointer-events: none;
        }

        /* ─── INPUT GROUP ─── */
        .input-group {
            margin-bottom: 16px;
        }
        .input-label {
            font-size: 11px; font-weight: 700;
            color: rgba(167,243,208,0.6);
            letter-spacing: 1px; text-transform: uppercase;
            display: block; margin-bottom: 8px;
        }
        .input-wrap {
            position: relative;
        }
        .input-wrap i.input-icon {
            position: absolute; left: 16px; top: 50%;
            transform: translateY(-50%);
            color: rgba(52,211,153,0.4); font-size: 14px;
            pointer-events: none;
            transition: color .2s;
        }
        .form-input {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1.5px solid rgba(52,211,153,0.15);
            border-radius: 14px;
            padding: 14px 16px 14px 44px;
            color: #fff;
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            outline: none;
            transition: border-color .25s, background .25s, box-shadow .25s;
        }
        .form-input::placeholder { color: rgba(167,243,208,0.25); }
        .form-input:focus {
            border-color: rgba(52,211,153,0.6);
            background: rgba(255,255,255,0.08);
            box-shadow: 0 0 0 3px rgba(52,211,153,0.08);
        }
        .form-input:focus + .input-icon,
        .input-wrap:focus-within i.input-icon { color: var(--g4); }

        /* password toggle eye */
        .eye-toggle {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: rgba(52,211,153,0.35);
            font-size: 14px; padding: 4px;
            transition: color .2s;
        }
        .eye-toggle:hover { color: var(--g4); }

        /* ─── CHECKBOX ROW ─── */
        .checkbox-row {
            display: flex; align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }
        .checkbox-label {
            display: flex; align-items: center; gap: 8px;
            font-size: 13px; color: var(--muted);
            cursor: pointer; user-select: none;
        }
        .checkbox-label input[type="checkbox"] {
            appearance: none; width: 18px; height: 18px;
            border: 1.5px solid rgba(52,211,153,0.3);
            border-radius: 6px; background: transparent;
            cursor: pointer; flex-shrink: 0;
            transition: all .2s; position: relative;
        }
        .checkbox-label input[type="checkbox"]:checked {
            background: var(--g3); border-color: var(--g3);
        }
        .checkbox-label input[type="checkbox"]:checked::after {
            content: '✓';
            position: absolute; inset: 0;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; color: #fff; font-weight: 700;
        }
        .forgot-link {
            font-size: 13px; color: var(--g4);
            cursor: pointer; text-decoration: none;
            transition: opacity .2s;
        }
        .forgot-link:hover { opacity: 0.75; }

        /* ─── SUBMIT BTN ─── */
        .submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #059669, #10b981);
            border: none; border-radius: 14px;
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px; font-weight: 700; letter-spacing: 0.3px;
            cursor: pointer;
            box-shadow: 0 8px 28px rgba(16,185,129,0.35);
            transition: transform .3s cubic-bezier(0.34,1.56,0.64,1), box-shadow .3s ease;
            position: relative; overflow: hidden;
            margin-bottom: 20px;
        }
        .submit-btn::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.15), transparent);
            opacity: 0; transition: opacity .2s;
        }
        .submit-btn:hover::before { opacity: 1; }
        .submit-btn:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 16px 40px rgba(16,185,129,0.45);
        }
        .submit-btn:active { transform: scale(0.97); }
        .submit-btn .btn-icon { margin-right: 8px; }

        /* ─── DIVIDER ─── */
        .divider {
            display: flex; align-items: center; gap: 14px;
            margin-bottom: 20px;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px;
            background: rgba(52,211,153,0.12);
        }
        .divider span {
            font-size: 12px; color: var(--muted);
            white-space: nowrap;
        }

        /* ─── SOCIAL BUTTON ─── */
        .social-btn {
            width: 100%;
            padding: 13px;
            background: rgba(255,255,255,0.04);
            border: 1.5px solid rgba(255,255,255,0.1);
            border-radius: 14px;
            color: rgba(255,255,255,0.75);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px; font-weight: 500;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            transition: all .25s;
            text-decoration: none;
        }
        .social-btn:hover {
            background: rgba(255,255,255,0.08);
            border-color: rgba(255,255,255,0.2);
            color: #fff;
            transform: translateY(-2px);
        }
        .google-icon {
            width: 18px; height: 18px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 48 48'%3E%3Cpath fill='%23EA4335' d='M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z'/%3E%3Cpath fill='%234285F4' d='M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z'/%3E%3Cpath fill='%23FBBC05' d='M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z'/%3E%3Cpath fill='%2334A853' d='M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.18 1.48-4.97 2.36-8.16 2.36-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z'/%3E%3Cpath fill='none' d='M0 0h48v48H0z'/%3E%3C/svg%3E") center/contain no-repeat;
            flex-shrink: 0;
        }

        /* ─── ERROR MESSAGE ─── */
        .form-error {
            font-size: 12px; color: #fca5a5;
            display: flex; align-items: center; gap: 6px;
            min-height: 18px; margin-top: -10px; margin-bottom: 10px;
            opacity: 0; transition: opacity .25s;
        }
        .form-error.show { opacity: 1; }

        /* ─── SUCCESS TOAST ─── */
        #login-toast {
            position: fixed; bottom: 32px; left: 50%;
            transform: translateX(-50%) translateY(80px);
            background: #065f46; color: #a7f3d0;
            border: 1px solid rgba(52,211,153,0.3);
            border-radius: 14px; padding: 14px 24px;
            font-size: 14px; font-weight: 600;
            display: flex; align-items: center; gap: 10px;
            box-shadow: 0 8px 28px rgba(0,0,0,0.3);
            z-index: 9999;
            transition: transform .5s cubic-bezier(0.34,1.56,0.64,1), opacity .4s;
            opacity: 0;
        }
        #login-toast.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }

        /* ─── CORNER ACCENTS ─── */
        .corner { position: absolute; width: 48px; height: 48px; }
        .corner-tl { top: 20px; left: 20px; border-top: 1.5px solid rgba(52,211,153,0.2); border-left: 1.5px solid rgba(52,211,153,0.2); border-radius: 10px 0 0 0; }
        .corner-br { bottom: 20px; right: 20px; border-bottom: 1.5px solid rgba(52,211,153,0.2); border-right: 1.5px solid rgba(52,211,153,0.2); border-radius: 0 0 10px 0; }

        /* ─── SCROLL LOCK ─── */
        .right-panel-inner {
            width: 100%; max-width: 420px;
            max-height: 100vh;
            overflow-y: auto;
            padding: 20px 0;
            scrollbar-width: none;
        }
        .right-panel-inner::-webkit-scrollbar { display: none; }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 768px) {
            .page-wrap { grid-template-columns: 1fr; }
            .left-panel { display: none; }
            .right-panel { padding: 32px 24px; }
            .right-panel::before { display: none; }
        }

        /* ─── PASSWORD STRENGTH ─── */
        .password-strength {
            height: 4px; border-radius: 999px;
            background: rgba(255,255,255,0.08);
            margin-top: 8px; overflow: hidden;
        }
        .strength-bar {
            height: 100%; border-radius: 999px;
            width: 0%; transition: width .4s ease, background .4s ease;
        }

        /* ─── FLOATING LABEL ANIMATION ─── */
        @keyframes labelFloat {
            from { opacity: 0; transform: translateY(6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .input-group { animation: labelFloat 0.4s ease both; }
        .input-group:nth-child(1) { animation-delay: 0.1s; }
        .input-group:nth-child(2) { animation-delay: 0.2s; }
        .input-group:nth-child(3) { animation-delay: 0.3s; }
    </style>
</head>
<body>

<!-- 3D Background Canvas -->
<canvas id="bg-canvas"></canvas>

<div class="page-wrap">
    <!-- ─── LEFT PANEL ─── -->
    <div class="left-panel">
        <div class="brand-mark">
            <div class="brand-icon">
                <svg width="28" height="28" viewBox="0 0 68 68" fill="none">
                    <path d="M34 58 Q10 42 10 22 Q10 6 34 4 Q58 6 58 22 Q58 42 34 58Z" fill="url(#lg)"/>
                    <defs><linearGradient id="lg" x1="35%" y1="20%" x2="90%" y2="100%"><stop offset="0%" stop-color="#6ee7b7"/><stop offset="100%" stop-color="#059669"/></linearGradient></defs>
                    <path d="M34 56 Q26 44 22 32" stroke="#047857" stroke-width="2.5" stroke-linecap="round" fill="none"/>
                </svg>
            </div>
            <div>
                <div class="brand-name">My <span>Carbon</span></div>
                <div class="brand-sub">SMK Negeri 3 Jember</div>
            </div>
        </div>

        <h1 class="left-headline">
            Lacak Jejak<br>
            <span class="hi">Karbonmu</span><br>
            Hari Ini ✦
        </h1>
        <p class="left-desc">
            Platform tracking emisi karbon siswa SMK 3 Jember. Bergabunglah dan jadilah bagian dari gerakan Gaya Hidup Hijau bersama ribuan siswa lainnya.
        </p>

        <div class="stat-pills">
            <div class="stat-pill"><div class="dot"></div> 847 Pengguna Aktif</div>
            <div class="stat-pill">🌿 12.4 ton CO₂ Dihindari</div>
            <div class="stat-pill">🏆 #1 Sekolah Hijau</div>
        </div>
    </div>

    <!-- ─── RIGHT PANEL ─── -->
    <div class="right-panel">
        <div class="corner corner-tl"></div>
        <div class="corner corner-br"></div>

        <div class="right-panel-inner">
        <div class="form-card">

            <!-- ─── FORM HEADER ─── -->
            <div class="form-header" id="form-header">
                <div class="form-title" id="form-title">Selamat Datang 👋</div>
                <div class="form-subtitle" id="form-subtitle">
                    Belum punya akun? <a onclick="switchToRegister()">Daftar di sini</a>
                </div>
            </div>

            <!-- ─── FORMS SWITCHER ─── -->
            <div class="forms-switcher" id="forms-switcher">

                <!-- LOGIN FORM -->
                <div class="form-panel" id="login-form">
                    <div class="input-group">
                        <label class="input-label">Username / NIS</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-user input-icon"></i>
                            <input class="form-input" type="text" id="login-user" placeholder="NIS atau nama pengguna" autocomplete="username">
                        </div>
                    </div>

                    <div class="input-group">
                        <label class="input-label">Password</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-lock input-icon"></i>
                            <input class="form-input" type="password" id="login-pass" placeholder="••••••••" autocomplete="current-password" onkeydown="if(event.key==='Enter') doLogin()">
                            <button class="eye-toggle" type="button" onclick="toggleEye('login-pass', this)" tabindex="-1">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        <div class="form-error" id="login-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span id="login-error-text">Password salah</span>
                        </div>
                    </div>

                    <div class="checkbox-row">
                        <label class="checkbox-label">
                            <input type="checkbox" id="remember-me"> Ingat Saya
                        </label>
                        <a class="forgot-link" onclick="showForgotToast()">Lupa Kata Sandi?</a>
                    </div>

                    <button class="submit-btn" onclick="doLogin()">
                        <i class="fa-solid fa-arrow-right-to-bracket btn-icon"></i>
                        Masuk ke Dashboard
                    </button>

                    <div class="divider"><span>atau lanjutkan dengan</span></div>

                    <a class="social-btn" onclick="socialLoginToast()">
                        <div class="google-icon"></div>
                        Lanjutkan dengan Google
                    </a>

                    <div style="margin-top:20px;text-align:center;font-size:12px;color:rgba(167,243,208,0.3);">
                        Demo: username apa saja · password: <strong style="color:rgba(52,211,153,0.6);">carbon2026</strong>
                    </div>
                </div>

                <!-- REGISTER FORM -->
                <div class="form-panel hidden-right" id="register-form">
                    <div class="input-group">
                        <label class="input-label">Nama Lengkap</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-id-badge input-icon"></i>
                            <input class="form-input" type="text" id="reg-name" placeholder="Nama lengkap kamu">
                        </div>
                    </div>
                    <div class="input-group">
                        <label class="input-label">NIS / Username</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-user input-icon"></i>
                            <input class="form-input" type="text" id="reg-user" placeholder="NIS atau username unik">
                        </div>
                    </div>
                    <div class="input-group">
                        <label class="input-label">Kelas</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-school input-icon"></i>
                            <input class="form-input" type="text" id="reg-class" placeholder="Contoh: X RPL 2" style="padding-left:44px;">
                        </div>
                    </div>
                    <div class="input-group">
                        <label class="input-label">Password</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-lock input-icon"></i>
                            <input class="form-input" type="password" id="reg-pass" placeholder="Min. 8 karakter" oninput="checkStrength(this.value)">
                            <button class="eye-toggle" type="button" onclick="toggleEye('reg-pass', this)" tabindex="-1">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        <div class="password-strength">
                            <div class="strength-bar" id="strength-bar"></div>
                        </div>
                    </div>
                    <div class="input-group">
                        <label class="input-label">Konfirmasi Password</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-shield-halved input-icon"></i>
                            <input class="form-input" type="password" id="reg-confirm" placeholder="Ulangi password">
                            <button class="eye-toggle" type="button" onclick="toggleEye('reg-confirm', this)" tabindex="-1">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        <div class="form-error" id="reg-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span id="reg-error-text">Password tidak cocok</span>
                        </div>
                    </div>

                    <button class="submit-btn" onclick="doRegister()" style="background:linear-gradient(135deg,#047857,#10b981);">
                        <i class="fa-solid fa-user-plus btn-icon"></i>
                        Buat Akun Saya
                    </button>

                    <div class="divider"><span>atau</span></div>
                    <a class="social-btn" onclick="socialLoginToast()">
                        <div class="google-icon"></div>
                        Daftar dengan Google
                    </a>
                </div>

            </div>
        </div>
        </div>
    </div>
</div>

<!-- Toast -->
<div id="login-toast">✅ <span id="toast-msg">Berhasil!</span></div>

<script>
// ─── FORM SWITCHING (smooth slide) ───────────────────────────────────────────
let isRegisterMode = false;

function switchToRegister() {
    if (isRegisterMode) return;
    isRegisterMode = true;

    const login = document.getElementById('login-form');
    const reg = document.getElementById('register-form');
    const title = document.getElementById('form-title');
    const sub = document.getElementById('form-subtitle');

    login.style.transform = 'translateX(-60px)';
    login.style.opacity = '0';
    login.style.transition = 'transform 0.45s cubic-bezier(0.4,0,0.2,1), opacity 0.35s ease';
    login.style.pointerEvents = 'none';

    setTimeout(() => {
        login.classList.add('hidden-left');
        reg.classList.remove('hidden-right');
        reg.style.transform = 'translateX(60px)';
        reg.style.opacity = '0';
        reg.style.position = '';
        reg.style.pointerEvents = '';
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                reg.style.transition = 'transform 0.45s cubic-bezier(0.34,1.2,0.64,1), opacity 0.35s ease';
                reg.style.transform = 'translateX(0)';
                reg.style.opacity = '1';
            });
        });
    }, 200);

    title.style.transition = 'opacity 0.25s';
    title.style.opacity = '0';
    sub.style.opacity = '0';
    setTimeout(() => {
        title.textContent = 'Buat Akun Baru 🌱';
        sub.innerHTML = 'Sudah punya akun? <a onclick="switchToLogin()">Masuk di sini</a>';
        title.style.opacity = '1';
        sub.style.opacity = '1';
    }, 260);
}

function switchToLogin() {
    if (!isRegisterMode) return;
    isRegisterMode = false;

    const login = document.getElementById('login-form');
    const reg = document.getElementById('register-form');
    const title = document.getElementById('form-title');
    const sub = document.getElementById('form-subtitle');

    reg.style.transform = 'translateX(60px)';
    reg.style.opacity = '0';
    reg.style.transition = 'transform 0.45s cubic-bezier(0.4,0,0.2,1), opacity 0.35s ease';
    reg.style.pointerEvents = 'none';

    setTimeout(() => {
        reg.classList.add('hidden-right');
        login.classList.remove('hidden-left');
        login.style.transform = 'translateX(-60px)';
        login.style.opacity = '0';
        login.style.position = '';
        login.style.pointerEvents = '';
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                login.style.transition = 'transform 0.45s cubic-bezier(0.34,1.2,0.64,1), opacity 0.35s ease';
                login.style.transform = 'translateX(0)';
                login.style.opacity = '1';
            });
        });
    }, 200);

    title.style.transition = 'opacity 0.25s';
    title.style.opacity = '0';
    sub.style.opacity = '0';
    setTimeout(() => {
        title.textContent = 'Selamat Datang 👋';
        sub.innerHTML = 'Belum punya akun? <a onclick="switchToRegister()">Daftar di sini</a>';
        title.style.opacity = '1';
        sub.style.opacity = '1';
    }, 260);
}

// ─── SHOW / HIDE PASSWORD ─────────────────────────────────────────────────────
function toggleEye(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
        btn.style.color = 'rgba(52,211,153,0.75)';
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
        btn.style.color = '';
    }
}

// ─── PASSWORD STRENGTH ────────────────────────────────────────────────────────
function checkStrength(val) {
    const bar = document.getElementById('strength-bar');
    let score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const pct = [0, 25, 50, 80, 100][score];
    const colors = ['', '#ef4444', '#f59e0b', '#10b981', '#34d399'];
    bar.style.width = pct + '%';
    bar.style.background = colors[score] || 'transparent';
}

// ─── LOGIN ────────────────────────────────────────────────────────────────────
function doLogin() {
    const user = document.getElementById('login-user').value.trim();
    const pass = document.getElementById('login-pass').value;
    const errEl = document.getElementById('login-error');
    const errTxt = document.getElementById('login-error-text');

    errEl.classList.remove('show');

    if (!user) {
        errTxt.textContent = 'Username tidak boleh kosong';
        errEl.classList.add('show');
        document.getElementById('login-user').focus();
        return;
    }
    if (pass !== 'carbon2026') {
        errTxt.textContent = 'Password salah. Coba: carbon2026';
        errEl.classList.add('show');
        const passInput = document.getElementById('login-pass');
        passInput.style.borderColor = 'rgba(239,68,68,0.6)';
        passInput.style.boxShadow = '0 0 0 3px rgba(239,68,68,0.08)';
        setTimeout(() => {
            passInput.style.borderColor = '';
            passInput.style.boxShadow = '';
        }, 2000);
        return;
    }

    // Success — simpan session & redirect ke carbon.php
    showToast('✅ Login berhasil! Selamat datang, ' + user + '! 🌿');
    const btn = document.querySelector('.submit-btn');
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Membuka Dashboard...';
    btn.style.opacity = '0.7';
    btn.style.transform = 'scale(0.97)';

    // Simpan info user ke sessionStorage
    sessionStorage.setItem('loggedInUser', user);
    sessionStorage.setItem('loginTime', Date.now().toString());
    sessionStorage.setItem('userName', user);

    setTimeout(() => {
        // Redirect ke carbon.php (dashboard utama)
        window.location.href = 'carbon.php';
    }, 1200);
}

// ─── REGISTER ────────────────────────────────────────────────────────────────
function doRegister() {
    const name = document.getElementById('reg-name').value.trim();
    const user = document.getElementById('reg-user').value.trim();
    const cls  = document.getElementById('reg-class').value.trim();
    const pass = document.getElementById('reg-pass').value;
    const conf = document.getElementById('reg-confirm').value;
    const errEl = document.getElementById('reg-error');
    const errTxt = document.getElementById('reg-error-text');

    errEl.classList.remove('show');

    if (!name || !user || !cls) {
        errTxt.textContent = 'Semua kolom wajib diisi';
        errEl.classList.add('show'); return;
    }
    if (pass.length < 8) {
        errTxt.textContent = 'Password minimal 8 karakter';
        errEl.classList.add('show'); return;
    }
    if (pass !== conf) {
        errTxt.textContent = 'Password tidak cocok!';
        errEl.classList.add('show'); return;
    }

    showToast('🎉 Akun berhasil dibuat! Silakan login.');
    setTimeout(() => switchToLogin(), 1200);
}

// ─── TOAST ────────────────────────────────────────────────────────────────────
function showToast(msg) {
    const t = document.getElementById('login-toast');
    document.getElementById('toast-msg').textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 3500);
}
function showForgotToast() { showToast('📧 Hubungi admin sekolah untuk reset password'); }
function socialLoginToast() { showToast('🔗 Google login akan tersedia setelah integrasi OAuth'); }

// ─── THREE.JS 3D BACKGROUND ───────────────────────────────────────────────────
(function init3D() {
    const script = document.createElement('script');
    script.src = 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js';
    script.onload = setup3D;
    document.head.appendChild(script);
})();

function setup3D() {
    const T = window.THREE;
    const canvas = document.getElementById('bg-canvas');
    const renderer = new T.WebGLRenderer({ canvas, alpha: true, antialias: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.toneMapping = T.ACESFilmicToneMapping;

    const scene = new T.Scene();
    const camera = new T.PerspectiveCamera(60, 1, 0.1, 200);
    camera.position.set(0, 0, 18);

    function resize() {
        renderer.setSize(canvas.clientWidth, canvas.clientHeight, false);
        camera.aspect = canvas.clientWidth / canvas.clientHeight;
        camera.updateProjectionMatrix();
    }
    resize();
    window.addEventListener('resize', resize);

    // Ambient + directional lights
    scene.add(new T.AmbientLight(0x1a4530, 1.5));
    const dirLight = new T.DirectionalLight(0x34d399, 2.5);
    dirLight.position.set(5, 8, 10);
    scene.add(dirLight);
    const fillLight = new T.PointLight(0x10b981, 1.5, 30);
    fillLight.position.set(-8, -3, 5);
    scene.add(fillLight);

    // Floating geometric shapes
    const shapes = [];
    const geos = [
        new T.IcosahedronGeometry(0.9, 0),
        new T.OctahedronGeometry(0.7, 0),
        new T.TetrahedronGeometry(0.65, 0),
        new T.IcosahedronGeometry(0.55, 1),
        new T.OctahedronGeometry(0.5, 0),
    ];
    const mats = [
        new T.MeshStandardMaterial({ color: 0x10b981, wireframe: false, roughness: 0.3, metalness: 0.6, transparent: true, opacity: 0.25 }),
        new T.MeshStandardMaterial({ color: 0x34d399, wireframe: true, transparent: true, opacity: 0.18 }),
        new T.MeshStandardMaterial({ color: 0x065f46, roughness: 0.5, metalness: 0.8, transparent: true, opacity: 0.3 }),
        new T.MeshStandardMaterial({ color: 0x6ee7b7, wireframe: true, transparent: true, opacity: 0.12 }),
        new T.MeshStandardMaterial({ color: 0x059669, roughness: 0.2, metalness: 0.9, transparent: true, opacity: 0.2 }),
    ];

    for (let i = 0; i < 12; i++) {
        const geo = geos[i % geos.length].clone();
        const mat = mats[i % mats.length];
        const mesh = new T.Mesh(geo, mat);
        mesh.position.set(
            (Math.random() - 0.5) * 28,
            (Math.random() - 0.5) * 16,
            (Math.random() - 0.5) * 12 - 4
        );
        mesh.rotation.set(Math.random() * Math.PI * 2, Math.random() * Math.PI * 2, 0);
        mesh.userData = {
            rx: (Math.random() - 0.5) * 0.008,
            ry: (Math.random() - 0.5) * 0.008,
            fy: Math.random() * 0.002 + 0.001,
            fz: Math.random() * 0.0015,
            initY: mesh.position.y,
            initZ: mesh.position.z,
            phase: Math.random() * Math.PI * 2,
        };
        scene.add(mesh);
        shapes.push(mesh);
    }

    // Particle field
    const PTCOUNT = 280;
    const ptPos = new Float32Array(PTCOUNT * 3);
    for (let i = 0; i < PTCOUNT; i++) {
        ptPos[i * 3]     = (Math.random() - 0.5) * 50;
        ptPos[i * 3 + 1] = (Math.random() - 0.5) * 30;
        ptPos[i * 3 + 2] = (Math.random() - 0.5) * 20 - 8;
    }
    const ptGeo = new T.BufferGeometry();
    ptGeo.setAttribute('position', new T.BufferAttribute(ptPos, 3));
    const ptMat = new T.PointsMaterial({ color: 0x34d399, size: 0.09, transparent: true, opacity: 0.4, sizeAttenuation: true });
    const particles = new T.Points(ptGeo, ptMat);
    scene.add(particles);

    // Mouse parallax
    let mx = 0, my = 0;
    document.addEventListener('mousemove', e => {
        mx = (e.clientX / window.innerWidth - 0.5) * 2;
        my = -(e.clientY / window.innerHeight - 0.5) * 2;
    });

    let t = 0;
    function animate() {
        requestAnimationFrame(animate);
        t += 0.012;

        // Subtle camera parallax
        camera.position.x += (mx * 1.5 - camera.position.x) * 0.04;
        camera.position.y += (my * 0.8 - camera.position.y) * 0.04;
        camera.lookAt(scene.position);

        // Rotate & float shapes
        shapes.forEach(m => {
            m.rotation.x += m.userData.rx;
            m.rotation.y += m.userData.ry;
            m.position.y = m.userData.initY + Math.sin(t + m.userData.phase) * 0.6;
            m.position.z = m.userData.initZ + Math.cos(t * 0.7 + m.userData.phase) * 0.4;
        });

        // Drift particles upward slowly
        const pos = ptGeo.attributes.position.array;
        for (let i = 1; i < PTCOUNT * 3; i += 3) {
            pos[i] += 0.008;
            if (pos[i] > 15) pos[i] = -15;
        }
        ptGeo.attributes.position.needsUpdate = true;
        particles.rotation.y += 0.0004;

        renderer.render(scene, camera);
    }
    animate();
}
</script>
</body>
</html>