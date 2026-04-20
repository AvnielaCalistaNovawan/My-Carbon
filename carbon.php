<!DOCTYPE html>
<html lang="id">
<head>
    <script type="module" src="https://unpkg.com/@splinetool/viewer@1.12.61/build/spline-viewer.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Carbon Tracker – SMK 3 Jember</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-1: #064e3b;
            --green-2: #065f46;
            --green-3: #10b981;
            --green-4: #34d399;
            --green-5: #a7f3d0;
            --amber: #f59e0b;
            --slate-0: #f8fafc;
            --slate-1: #f1f5f9;
            --slate-2: #e2e8f0;
            --slate-6: #475569;
            --slate-8: #1e293b;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--slate-0);
            color: var(--slate-8);
        }
        .heading-font { font-family: 'Space Grotesk', sans-serif; }

        /* SIDEBAR */
        #sidebar {
            transition: transform 0.3s ease;
        }
        .sidebar-link {
            transition: all 0.18s cubic-bezier(.4,0,.2,1);
            border-radius: 14px;
        }
        .sidebar-link:hover {
            background: #ecfdf5;
            transform: translateX(3px);
        }
        .nav-active {
            background: var(--theme-nav-bg, linear-gradient(90deg,#10b981,#34d399));
            color: #fff !important;
            box-shadow: 0 4px 14px rgba(16,185,129,0.35);
        }
        .nav-active i { color: #fff !important; }

        /* ECO GRADIENT — uses theme variables */
        .eco-bg { background: var(--theme-eco-bg, linear-gradient(135deg,#064e3b 0%,#10b981 60%,#34d399 100%)); }
        .eco-bg-light { background: var(--theme-eco-light, linear-gradient(135deg,#ecfdf5,#d1fae5)); }

        /* CARDS - see micro-interactions for enhanced hover */

        /* BADGE */
        .badge { display:inline-flex;align-items:center;gap:4px;border-radius:999px;padding:3px 12px;font-size:11px;font-weight:600; }
        .badge-green { background:#d1fae5;color:#065f46; }
        .badge-amber { background:#fef3c7;color:#92400e; }
        .badge-purple { background:#ede9fe;color:#5b21b6; }
        .badge-red { background:#fee2e2;color:#991b1b; }
        .badge-blue { background:#dbeafe;color:#1e40af; }

        /* DONUT CHART */
        .donut-ring { animation: donut-fill 1.2s ease forwards; }
        @keyframes donut-fill { from { stroke-dashoffset: 100; } }

        /* ============= MICRO-INTERACTIONS ============= */
        /* Magnetic-ish button hover */
        .btn-primary {
            background: linear-gradient(135deg,#059669,#10b981);
            color:#fff;border-radius:999px;padding:12px 28px;
            font-weight:700;font-size:14px;
            transition: all .25s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow:0 4px 16px #10b98155;
            display:inline-flex;align-items:center;gap:8px;cursor:pointer;border:none;
            position:relative; overflow:hidden;
        }
        .btn-primary::after {
            content:''; position:absolute; inset:0;
            background:linear-gradient(135deg, rgba(255,255,255,0.2), transparent);
            opacity:0; transition:opacity .2s;
        }
        .btn-primary:hover::after { opacity:1; }
        .btn-primary:hover {
            transform: translateY(-3px) scale(1.04);
            box-shadow: 0 12px 32px #10b98177;
        }
        .btn-primary:active {
            transform: scale(0.95) translateY(0);
            box-shadow: 0 2px 8px #10b98144;
            transition: all .1s ease;
        }
        .btn-outline {
            background:transparent;border:2px solid #10b981;color:#059669;
            border-radius:999px;padding:10px 24px;font-weight:600;font-size:14px;
            transition: all .25s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor:pointer;
            display:inline-flex;align-items:center;gap:8px;
        }
        .btn-outline:hover {
            background:#ecfdf5;
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 6px 20px #10b98122;
        }
        .btn-outline:active {
            transform: scale(0.96);
            transition: all .1s ease;
        }
        /* Card interactions */
        .card {
            background: #fff;
            border-radius: 22px;
            border: 1px solid var(--slate-2);
            transition: transform .3s cubic-bezier(0.34, 1.2, 0.64, 1), box-shadow .3s ease;
        }
        .card:hover {
            transform: translateY(-4px) scale(1.005);
            box-shadow: 0 20px 50px -10px rgba(16,185,129,.15), 0 8px 20px -5px rgba(0,0,0,.08);
        }
        /* Sidebar link ripple */
        .sidebar-link {
            transition: all 0.22s cubic-bezier(.4,0,.2,1);
            border-radius: 14px;
            position:relative; overflow:hidden;
        }
        .sidebar-link::before {
            content:''; position:absolute; inset:0; border-radius:14px;
            background:radial-gradient(circle at var(--mx,50%) var(--my,50%), rgba(16,185,129,0.15) 0%, transparent 70%);
            opacity:0; transition:opacity .3s;
        }
        .sidebar-link:hover::before { opacity:1; }
        .sidebar-link:hover { background: #ecfdf5; transform: translateX(4px); }
        /* Bouncy click on interactive elements */
        @keyframes bouncy-click {
            0% { transform:scale(1); }
            40% { transform:scale(0.92); }
            70% { transform:scale(1.06); }
            100% { transform:scale(1); }
        }
        .bouncy-click { animation: bouncy-click 0.4s cubic-bezier(0.34,1.56,0.64,1); }
        /* Custom cursor dot (subtle) */
        .cursor-dot {
            width:8px; height:8px; border-radius:50%;
            background:#10b981; position:fixed; pointer-events:none;
            z-index:999999; transition:transform .15s ease, opacity .3s ease;
            mix-blend-mode:difference; opacity:0.7;
            transform:translate(-50%,-50%);
        }
        .cursor-ring {
            width:32px; height:32px; border-radius:50%;
            border:1.5px solid rgba(16,185,129,0.5); position:fixed; pointer-events:none;
            z-index:999998; transition:transform .08s ease, width .2s ease, height .2s ease, opacity .3s;
            transform:translate(-50%,-50%);
        }
        /* Number counter animation */
        @keyframes num-pop { 0%{transform:scale(1)} 50%{transform:scale(1.15)} 100%{transform:scale(1)} }
        .num-pop { animation: num-pop 0.3s cubic-bezier(0.34,1.56,0.64,1); }
        /* Floating label on stat cards */
        .stat-float {
            animation: stat-float-in 0.5s cubic-bezier(0.34,1.4,0.64,1) both;
        }
        @keyframes stat-float-in {
            from { opacity:0; transform:translateY(12px) scale(0.9); }
            to { opacity:1; transform:translateY(0) scale(1); }
        }

        /* RANGE SLIDER */
        input[type=range] { accent-color:#10b981; }
        input[type=number] {
            appearance:textfield;
            -moz-appearance:textfield;
            background:#f8fafc;border:2px solid #e2e8f0;
            border-radius:14px;padding:12px 18px;font-size:15px;font-weight:600;
            width:100%;color:#1e293b;transition:border .2s;outline:none;
        }
        input[type=number]:focus { border-color:#10b981;background:#fff; }
        input[type=number]::-webkit-outer-spin-button,
        input[type=number]::-webkit-inner-spin-button { -webkit-appearance:none;margin:0; }

        select {
            appearance:none;background:#f8fafc url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23475569' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E") no-repeat right 14px center;
            border:2px solid #e2e8f0;border-radius:14px;padding:12px 40px 12px 16px;
            font-size:14px;font-family:inherit;color:#1e293b;width:100%;
            cursor:pointer;outline:none;transition:border .2s;
        }
        select:focus { border-color:#10b981; }

        /* TABS */
        .tab-btn {
            padding:12px 24px;border-bottom:3px solid transparent;
            font-weight:600;font-size:14px;color:#94a3b8;cursor:pointer;
            transition:all .2s;white-space:nowrap;background:transparent;border-top:none;border-left:none;border-right:none;
        }
        .tab-btn:hover { color:#10b981; }
        .tab-active { border-bottom-color:#10b981 !important;color:#059669 !important; }

        /* PROGRESS */
        .progress-bar { height:8px;background:#e2e8f0;border-radius:999px;overflow:hidden; }
        .progress-fill { height:100%;border-radius:999px;transition:width 1s cubic-bezier(.4,0,.2,1); }

        /* RESULT METER */
        .meter-track { height:12px;background:#e2e8f0;border-radius:999px;overflow:hidden;position:relative; }
        .meter-fill { height:100%;border-radius:999px;transition:width .6s; }
        .meter-green .meter-fill { background:linear-gradient(90deg,#10b981,#34d399); }
        .meter-amber .meter-fill { background:linear-gradient(90deg,#f59e0b,#fcd34d); }
        .meter-red .meter-fill { background:linear-gradient(90deg,#ef4444,#fca5a5); }

        /* LEADERBOARD */
        .lb-row { transition:background .15s; }
        .lb-row:hover { background:#f0fdf4; }
        .lb-my-row { background:#ecfdf5;border-left:4px solid #10b981; }

        /* SERTIFIKAT */
        .cert-card {
            background:linear-gradient(135deg,#fff 0%,#f0fdf4 100%);
            border:2px solid #d1fae5;border-radius:24px;
            position:relative;overflow:hidden;
        }
        .cert-card::before {
            content:'';position:absolute;top:-20px;right:-20px;
            width:100px;height:100px;
            background:radial-gradient(circle,#34d39933 0%,transparent 70%);
            border-radius:50%;
        }
        .cert-locked { filter:grayscale(1);opacity:.5; }

        /* EDUKASI */
        .edu-card { cursor:pointer; }
        .edu-card:hover .edu-expand { max-height:400px !important;opacity:1 !important; }
        .edu-expand { max-height:0;opacity:0;overflow:hidden;transition:max-height .4s ease,opacity .3s; }

        /* PROFIL */
        .profile-avatar { width:100px;height:100px;border-radius:28px;object-fit:cover;
            box-shadow:0 8px 30px #10b98133; border:4px solid #fff; }
        .stat-box { background:#f8fafc;border-radius:16px;padding:16px 20px;text-align:center; }

        /* NOTIF TOAST */
        #toast {
            position:fixed;bottom:28px;right:28px;z-index:9999;
            background:#1e293b;color:#fff;padding:14px 22px;border-radius:16px;
            display:flex;align-items:center;gap:10px;font-size:14px;font-weight:600;
            box-shadow:0 8px 30px rgba(0,0,0,.25);
            transform:translateY(80px);opacity:0;
            transition:all .4s cubic-bezier(.34,1.56,.64,1);
        }
        #toast.show { transform:translateY(0);opacity:1; }

        /* MODAL */
        .modal-overlay {
            position:fixed;inset:0;background:rgba(0,0,0,.6);
            display:flex;align-items:center;justify-content:center;z-index:9998;
            backdrop-filter:blur(4px);
        }
        .modal-box {
            background:#fff;border-radius:28px;max-width:440px;width:calc(100% - 32px);
            overflow:hidden;animation:modal-in .35s cubic-bezier(.34,1.56,.64,1);
        }
        @keyframes modal-in { from{transform:scale(.8);opacity:0} to{transform:scale(1);opacity:1} }

        /* SCROLLBAR */
        ::-webkit-scrollbar { width:5px;height:5px; }
        ::-webkit-scrollbar-track { background:transparent; }
        ::-webkit-scrollbar-thumb { background:#cbd5e1;border-radius:999px; }

        /* ANIMATIONS */
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
        .float { animation:float 3s ease-in-out infinite; }
        @keyframes pulse-dot { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(.8)} }
        .pulse-dot { animation:pulse-dot 1.5s infinite; }
        @keyframes count-up { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:translateY(0)} }
        .count-up { animation:count-up .5s ease forwards; }
        .page { animation:page-in .35s ease; }

        /* ============= LAYOUT FIX — Pages without sidebar =============*/
        .page { width: 100%; }
        /* When sidebar is hidden on mobile, main content must fill full width */
        @media(max-width:768px) {
            #main-content { margin-left: 0 !important; width: 100% !important; }
        }

        /* LAYOUT FIX — No wasted blank space on left.
           Page inner divs now use responsive max-width that fills space properly. */
        #main-content { width: 100%; }
        /* Override Tailwind max-w to expand fully on any screen size */
        .page > .max-w-3xl,
        .page > .max-w-4xl,
        .page > .max-w-5xl { max-width: 100% !important; }
        @keyframes page-in { from{opacity:0;transform:translateX(12px)} to{opacity:1;transform:translateX(0)} }

        /* CHART BARS */
        .chart-bar { transition:height .6s cubic-bezier(.4,0,.2,1); }
        .chart-bar:hover { filter:brightness(1.1); }

        /* MOBILE */
        @media(max-width:768px){
            #sidebar { position:fixed;top:0;left:0;height:100%;z-index:200; transform:translateX(-100%); }
            #sidebar.open { transform:translateX(0); }
            .overlay { display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:199; }
            .overlay.show { display:block; }
        }

        /* ============= LOADING SCREEN PREMIUM ============= */
        #loading-screen {
            position: fixed; inset: 0; z-index: 99999;
            background: #020d08;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            overflow: hidden;
        }
        /* Animated mesh gradient background */
        .load-bg-mesh {
            position:absolute; inset:0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 30%, rgba(16,185,129,0.18) 0%, transparent 70%),
                radial-gradient(ellipse 60% 80% at 80% 70%, rgba(6,78,59,0.35) 0%, transparent 60%),
                radial-gradient(ellipse 100% 50% at 50% 100%, rgba(52,211,153,0.12) 0%, transparent 50%);
            animation: mesh-pulse 8s ease-in-out infinite alternate;
        }
        @keyframes mesh-pulse {
            from { opacity:0.7; transform:scale(1); }
            to { opacity:1; transform:scale(1.05); }
        }
        /* Hexagonal grid overlay */
        .load-hex-grid {
            position:absolute; inset:0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='104' viewBox='0 0 60 104'%3E%3Cpath d='M30 0 L60 17.3 L60 52 L30 69.3 L0 52 L0 17.3Z' fill='none' stroke='rgba(52,211,153,0.06)' stroke-width='0.5'/%3E%3Cpath d='M30 34.7 L60 52 L60 86.6 L30 104 L0 86.6 L0 52Z' fill='none' stroke='rgba(52,211,153,0.06)' stroke-width='0.5'/%3E%3C/svg%3E");
            opacity:0.5;
        }
        /* Floating orbs */
        .load-orb {
            position:absolute; border-radius:50%;
            filter:blur(60px); pointer-events:none;
        }
        .load-orb-1 { width:400px; height:400px; background:rgba(16,185,129,0.12); top:-100px; left:-100px; animation: orb-drift1 12s ease-in-out infinite alternate; }
        .load-orb-2 { width:300px; height:300px; background:rgba(52,211,153,0.1); bottom:-80px; right:-80px; animation: orb-drift2 10s ease-in-out infinite alternate; }
        .load-orb-3 { width:200px; height:200px; background:rgba(6,78,59,0.3); top:50%; left:50%; transform:translate(-50%,-50%); animation: orb-drift3 7s ease-in-out infinite alternate; }
        @keyframes orb-drift1 { from{transform:translate(0,0)} to{transform:translate(60px,40px)} }
        @keyframes orb-drift2 { from{transform:translate(0,0)} to{transform:translate(-50px,-30px)} }
        @keyframes orb-drift3 { from{transform:translate(-50%,-50%) scale(1)} to{transform:translate(-50%,-50%) scale(1.3)} }

        /* Particles */
        .load-particles { position:absolute; inset:0; overflow:hidden; }
        .load-particle {
            position:absolute; border-radius:50%;
            background: rgba(52,211,153,0.4);
            animation: particle-float linear infinite;
        }
        @keyframes particle-float {
            0% { transform: translateY(110vh) scale(0); opacity:0; }
            5% { opacity:1; transform: translateY(90vh) scale(1); }
            90% { opacity:0.8; }
            100% { transform: translateY(-10vh) scale(0.5); opacity:0; }
        }
        /* Main content */
        .load-logo-wrap {
            position:relative; z-index:2;
            display:flex; flex-direction:column; align-items:center; gap:22px;
        }
        /* Animated SVG globe */
        .load-globe-container {
            position:relative; width:130px; height:130px;
            animation: load-entrance 1s cubic-bezier(0.34,1.56,0.64,1) forwards;
            opacity:0;
        }
        @keyframes load-entrance {
            from { opacity:0; transform:scale(0.3) translateY(50px) rotate(-20deg); }
            to { opacity:1; transform:scale(1) translateY(0) rotate(0deg); }
        }
        .load-globe-ring {
            position:absolute; inset:-12px;
            border-radius:50%; border:2px solid rgba(52,211,153,0.3);
            animation: ring-spin 4s linear infinite;
        }
        .load-globe-ring-2 {
            position:absolute; inset:-24px;
            border-radius:50%; border:1px solid rgba(52,211,153,0.15);
            animation: ring-spin 7s linear infinite reverse;
        }
        .load-globe-dot {
            position:absolute; width:8px; height:8px; border-radius:50%; background:#34d399;
            box-shadow:0 0 12px #34d399;
            top:-4px; left:calc(50% - 4px);
            transform-origin: 4px calc(12px + 65px);
            animation: dot-orbit 4s linear infinite;
        }
        @keyframes ring-spin { from{transform:rotate(0deg)} to{transform:rotate(360deg)} }
        @keyframes dot-orbit { from{transform:rotate(0deg)} to{transform:rotate(360deg)} }
        .load-icon-box {
            width:130px; height:130px; border-radius:40px;
            background: linear-gradient(145deg, #0a3d2e 0%, #064e3b 40%, #065f46 100%);
            display:flex; align-items:center; justify-content:center;
            box-shadow:
                0 0 0 1px rgba(52,211,153,0.2),
                0 20px 60px rgba(0,0,0,0.5),
                inset 0 1px 0 rgba(255,255,255,0.1);
            overflow:hidden; position:relative;
        }
        .load-icon-box::before {
            content:''; position:absolute; inset:0;
            background: radial-gradient(circle at 30% 30%, rgba(52,211,153,0.15) 0%, transparent 60%);
        }
        .load-icon-svg { width:68px; height:68px; animation:icon-breathe 3s ease-in-out infinite; }
        @keyframes icon-breathe { 0%,100%{transform:scale(1)} 50%{transform:scale(1.08)} }
        /* Text */
        .load-text-wrap {
            text-align:center;
            animation: text-entrance 1s cubic-bezier(0.34,1.2,0.64,1) 0.3s forwards;
            opacity:0;
        }
        @keyframes text-entrance {
            from { opacity:0; transform:translateY(20px); }
            to { opacity:1; transform:translateY(0); }
        }
        .load-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2.6rem; font-weight:800; line-height:1;
            color:#fff; letter-spacing:-1px;
        }
        .load-title .accent { 
            color:transparent;
            background: linear-gradient(90deg, #34d399, #10b981, #6ee7b7);
            -webkit-background-clip:text; background-clip:text;
            animation: text-shimmer 2s ease-in-out infinite;
        }
        @keyframes text-shimmer {
            0%,100% { background-position:0% 50%; }
            50% { background-position:100% 50%; }
        }
        .load-sub {
            color: rgba(167,243,208,0.6); font-size:0.75rem;
            letter-spacing: 4px; text-transform:uppercase;
            font-weight:700; margin-top:6px;
        }
        /* Progress */
        .load-progress-wrap {
            width:300px;
            animation: text-entrance 1s ease 0.6s forwards;
            opacity:0;
        }
        .load-bar-track {
            height: 10px; background:rgba(255,255,255,0.08);
            border-radius:999px; overflow:hidden;
            box-shadow:0 0 20px rgba(52,211,153,0.1);
        }
        .load-bar-fill {
            height:100%; background:linear-gradient(90deg,#065f46,#10b981,#34d399,#a7f3d0);
            border-radius:999px; width:100%;
            transform-origin: left center;
            transform: scaleX(0);
            animation: load-bar-anim 2.6s cubic-bezier(0.25,0.46,0.45,0.94) forwards;
        }
        @keyframes load-bar-anim {
            0%   { transform: scaleX(0); }
            40%  { transform: scaleX(0.40); }
            70%  { transform: scaleX(0.75); }
            100% { transform: scaleX(1); }
        }
        .load-status {
            color:rgba(167,243,208,0.5); font-size:0.72rem;
            text-align:center; margin-top:10px; letter-spacing:1px;
            font-weight:600; text-transform:uppercase;
            transition:opacity 0.4s ease;
        }
        /* Tip */
        .load-tip {
            position:absolute; bottom:36px; left:50%; transform:translateX(-50%);
            color:rgba(167,243,208,0.4); font-size:0.72rem; text-align:center;
            white-space:nowrap;
            animation: tip-fade 0.8s ease 1.8s both;
        }
        @keyframes tip-fade { from{opacity:0;transform:translateX(-50%) translateY(8px)} to{opacity:1;transform:translateX(-50%) translateY(0)} }
        /* Corner accents */
        .load-corner { position:absolute; width:80px; height:80px; }
        .load-corner-tl { top:24px; left:24px; border-top:1.5px solid rgba(52,211,153,0.25); border-left:1.5px solid rgba(52,211,153,0.25); border-radius:8px 0 0 0; }
        .load-corner-tr { top:24px; right:24px; border-top:1.5px solid rgba(52,211,153,0.25); border-right:1.5px solid rgba(52,211,153,0.25); border-radius:0 8px 0 0; }
        .load-corner-bl { bottom:24px; left:24px; border-bottom:1.5px solid rgba(52,211,153,0.25); border-left:1.5px solid rgba(52,211,153,0.25); border-radius:0 0 0 8px; }
        .load-corner-br { bottom:24px; right:24px; border-bottom:1.5px solid rgba(52,211,153,0.25); border-right:1.5px solid rgba(52,211,153,0.25); border-radius:0 0 8px 0; }

        /* Loading screen exit — slow fade */
        #loading-screen {
            transition: opacity 1.2s ease-in-out;
        }
        /* Bubble diagonal exit transition */
        .bubble-transition-wrap {
            position: fixed; inset: 0; z-index: 999999;
            pointer-events: none; overflow: hidden;
            will-change: contents;
        }
        .bubble-exit {
            position: absolute;
            border-radius: 50%;
            will-change: transform, opacity;
            background: radial-gradient(circle at 35% 35%, rgba(110,231,183,0.55), rgba(6,78,59,0.92));
            animation: bubble-gpu-smooth cubic-bezier(0.22,1,0.36,1) forwards;
        }
        @keyframes bubble-gpu-smooth {
            0%   { transform: translate(var(--bx, 0px), var(--by, 0px)) scale(0); opacity: 0; }
            12%  { opacity: 1; }
            65%  { opacity: 0.9; }
            100% { transform: translate(calc(var(--bx, 0px) + var(--tx, -80vw)), calc(var(--by, 0px) + var(--ty, 70vh))) scale(1); opacity: 0; }
        }
        #loading-screen.fade-out {
            opacity: 0;
            pointer-events: none;
        }
        /* SVG leaf decorations on loader */
        .load-deco { position:absolute; opacity:0.05; pointer-events:none; }

        /* ============= MAIN APP ENTRY ANIMATION ============= */
        #app-wrapper {
            opacity:0; transform:scale(0.97) translateY(24px);
            transition: opacity 1.1s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.2s,
                        transform 1.2s cubic-bezier(0.34, 1.2, 0.64, 1) 0.2s;
            filter: blur(4px);
        }
        #app-wrapper.revealed {
            opacity:1; transform:scale(1) translateY(0);
            filter: blur(0px);
            transition: opacity 1.1s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.2s,
                        transform 1.2s cubic-bezier(0.34, 1.2, 0.64, 1) 0.2s,
                        filter 0.9s ease 0.2s;
        }

        /* ============= CAROUSEL ============= */
        .carousel-wrap {
            position:relative; overflow:hidden; border-radius:20px;
            height:100%; min-height:220px;
        }
        .carousel-track {
            display:flex; height:100%;
            transition: transform 0.6s cubic-bezier(0.4,0,0.2,1);
        }
        .carousel-slide {
            min-width:100%; height:100%;
            position:relative; overflow:hidden; border-radius:20px;
        }
        .carousel-slide img { width:100%; height:100%; object-fit:cover; }
        .carousel-overlay {
            position:absolute; inset:0;
            background:linear-gradient(to top, rgba(6,78,59,0.85) 0%, transparent 60%);
            display:flex; flex-direction:column; justify-content:flex-end; padding:20px;
        }
        .carousel-nav {
            position:absolute; top:50%; transform:translateY(-50%);
            background:rgba(255,255,255,0.2); backdrop-filter:blur(8px);
            border:1px solid rgba(255,255,255,0.3);
            color:#fff; width:36px; height:36px; border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            cursor:pointer; transition:all .2s; font-size:12px; z-index:5;
        }
        .carousel-nav:hover { background:rgba(255,255,255,0.35); }
        .carousel-nav.prev { left:10px; }
        .carousel-nav.next { right:10px; }
        .carousel-dots {
            position:absolute; bottom:10px; left:50%; transform:translateX(-50%);
            display:flex; gap:6px; z-index:5;
        }
        .carousel-dot {
            width:6px; height:6px; border-radius:999px;
            background:rgba(255,255,255,0.4); cursor:pointer;
            transition:all .3s;
        }
        .carousel-dot.active { background:#fff; width:20px; }

        /* ============= SETTINGS PAGE ============= */
        .settings-menu-item {
            display:flex; align-items:center; gap:12px;
            padding:14px 18px; border-radius:16px;
            cursor:pointer; font-weight:500; color:#475569;
            transition:all .2s;
        }
        .settings-menu-item:hover { background:#f0fdf4; color:#059669; }
        .settings-menu-item.active {
            background: var(--theme-nav-bg, linear-gradient(135deg,#059669,#10b981));
            color:#fff;
        }
        .settings-menu-item.active i { color:#fff !important; }
        .settings-toggle {
            width:52px; height:28px; border-radius:999px;
            background:#e2e8f0; cursor:pointer; position:relative;
            transition:background .3s; border:none; outline:none;
            flex-shrink:0;
        }
        .settings-toggle::after {
            content:''; position:absolute; top:4px; left:4px;
            width:20px; height:20px; border-radius:50%;
            background:#fff; transition:transform .3s;
            box-shadow:0 1px 4px rgba(0,0,0,0.2);
        }
        .settings-toggle.on { background:linear-gradient(135deg,#059669,#10b981); }
        .settings-toggle.on::after { transform:translateX(24px); }

        /* ============= POPUP MODAL ============= */
        .edu-popup-overlay {
            position:fixed; inset:0; background:rgba(2,44,34,0.7);
            display:flex; align-items:center; justify-content:center;
            z-index:9997; backdrop-filter:blur(6px);
            opacity:0; animation: popup-bg-in 0.4s ease forwards;
        }
        @keyframes popup-bg-in { to { opacity:1; } }
        .edu-popup-box {
            background:#fff; border-radius:28px;
            max-width:560px; width:calc(100%-40px);
            overflow:hidden; position:relative;
            transform:scale(0.8) translateY(30px);
            opacity:0;
            animation: popup-box-in 0.5s cubic-bezier(0.34,1.56,0.64,1) 0.1s forwards;
            max-height:90vh; overflow-y:auto;
        }
        @keyframes popup-box-in {
            to { transform:scale(1) translateY(0); opacity:1; }
        }
        .edu-popup-anim-area {
            height:180px; overflow:hidden; position:relative;
            display:flex; align-items:center; justify-content:center;
        }

        /* ============= PROFILE PHOTO UPLOAD ============= */
        .avatar-upload-ring {
            position:relative; display:inline-block; cursor:pointer;
        }
        .avatar-upload-ring:hover .avatar-upload-btn { opacity:1; }
        .avatar-upload-btn {
            position:absolute; inset:0; border-radius:28px;
            background:rgba(6,78,59,0.6); display:flex;
            align-items:center; justify-content:center;
            opacity:0; transition:opacity .25s;
            color:#fff; font-size:22px;
        }
    
        /* ============= NEWS ARTICLE MODAL ============= */
        .news-modal-overlay {
            position: fixed; inset: 0;
            background: rgba(2,13,8,0.88);
            display: flex; align-items: center; justify-content: center;
            z-index: 9995; backdrop-filter: blur(12px);
            opacity: 0; animation: news-bg-in 0.4s ease forwards;
        }
        @keyframes news-bg-in { to { opacity: 1; } }
        .news-modal-box {
            background: #fff; border-radius: 28px;
            max-width: 680px; width: calc(100% - 32px);
            max-height: 90vh; overflow-y: auto;
            transform: scale(0.85) translateY(40px); opacity: 0;
            animation: news-box-in 0.5s cubic-bezier(0.34,1.4,0.64,1) 0.1s forwards;
            position: relative;
        }
        @keyframes news-box-in {
            to { transform: scale(1) translateY(0); opacity: 1; }
        }
        .news-modal-hero {
            width: 100%; height: 280px; object-fit: cover;
            border-radius: 24px 24px 0 0; display: block;
        }
        .news-modal-body { padding: 28px; }
        .news-modal-close {
            position: absolute; top: 16px; right: 16px; z-index: 10;
            width: 40px; height: 40px; border-radius: 50%;
            background: rgba(0,0,0,0.5); backdrop-filter: blur(8px);
            border: none; color: #fff; font-size: 18px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all .2s;
        }
        .news-modal-close:hover { background: rgba(0,0,0,0.75); transform: scale(1.1); }

        /* ============= ONBOARDING KUESIONER ============= */
        #onboarding-screen {
            position: fixed; inset: 0; z-index: 99998;
            background: linear-gradient(135deg, #022c1a 0%, #064e3b 50%, #065f46 100%);
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
        }
        .onboard-bg-orb {
            position: absolute; border-radius: 50%; pointer-events: none;
            filter: blur(80px);
        }
        .onboard-progress-dots {
            display: flex; gap: 10px; justify-content: center; margin-bottom: 36px;
        }
        .onboard-dot {
            width: 10px; height: 10px; border-radius: 50%;
            background: rgba(167,243,208,0.25);
            transition: all 0.4s cubic-bezier(0.34,1.4,0.64,1);
        }
        .onboard-dot.active {
            background: #34d399; width: 28px; border-radius: 999px;
        }
        .onboard-card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(52,211,153,0.2);
            border-radius: 28px; padding: 40px;
            max-width: 520px; width: calc(100% - 40px);
            position: relative; z-index: 2;
            text-align: center;
        }
        .onboard-question {
            transition: opacity 0.5s ease, transform 0.5s cubic-bezier(0.34,1.2,0.64,1);
        }
        .onboard-question.fade-out {
            opacity: 0; transform: translateX(-30px);
        }
        .onboard-question.fade-in {
            opacity: 1; transform: translateX(0);
        }
        .onboard-option {
            background: rgba(255,255,255,0.07);
            border: 1.5px solid rgba(52,211,153,0.2);
            border-radius: 16px; padding: 14px 20px;
            color: #a7f3d0; font-size: 14px; font-weight: 600;
            cursor: pointer; transition: all 0.25s; text-align: left;
            display: flex; align-items: center; gap: 12px;
            width: 100%; margin-bottom: 10px;
        }
        .onboard-option:hover, .onboard-option.selected {
            background: rgba(52,211,153,0.2);
            border-color: rgba(52,211,153,0.7);
            color: #fff; transform: translateX(4px);
        }
        .onboard-option .option-letter {
            width: 28px; height: 28px; border-radius: 50%;
            background: rgba(52,211,153,0.25);
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 800; flex-shrink: 0;
        }
        .onboard-btn {
            background: linear-gradient(135deg, #059669, #10b981);
            color: #fff; border: none; border-radius: 999px;
            padding: 14px 36px; font-weight: 800; font-size: 15px;
            cursor: pointer; margin-top: 20px; width: 100%;
            transition: all .3s cubic-bezier(0.34,1.4,0.64,1);
            box-shadow: 0 6px 24px rgba(16,185,129,0.4);
        }
        .onboard-btn:hover { transform: translateY(-3px) scale(1.03); box-shadow: 0 12px 32px rgba(16,185,129,0.5); }
        .onboard-skip {
            color: rgba(167,243,208,0.45); font-size: 13px;
            cursor: pointer; margin-top: 16px; display: block;
            transition: color .2s;
        }
        .onboard-skip:hover { color: rgba(167,243,208,0.75); }
        .onboard-referral-input {
            width: 100%; background: rgba(255,255,255,0.1);
            border: 1.5px solid rgba(52,211,153,0.3);
            border-radius: 16px; padding: 14px 20px;
            color: #fff; font-size: 15px; font-weight: 600;
            font-family: inherit; outline: none; letter-spacing: 3px;
            text-align: center; text-transform: uppercase;
            transition: border .25s;
        }
        .onboard-referral-input::placeholder { color: rgba(167,243,208,0.35); letter-spacing: 2px; text-transform: none; }
        .onboard-referral-input:focus { border-color: rgba(52,211,153,0.7); }

        /* login page moved to login.php */

        /* ============= REFERRAL CODE on Profile ============= */
        .referral-code-box {
            background: linear-gradient(135deg, #f0fdf4, #ecfdf5);
            border: 2px dashed #34d399;
            border-radius: 20px; padding: 20px;
            text-align: center; position: relative;
        }
        .referral-code-display {
            font-family: 'Space Grotesk', monospace;
            font-size: 2rem; font-weight: 800;
            color: #065f46; letter-spacing: 6px;
            display: block; margin: 10px 0;
        }
    </style>
</head>
<body>

<!-- ============= LOADING SCREEN PREMIUM ============= -->
<div id="loading-screen" style="display:none;">
    <!-- Background layers -->
    <div class="load-bg-mesh"></div>
    <div class="load-hex-grid"></div>
    <div class="load-orb load-orb-1"></div>
    <div class="load-orb load-orb-2"></div>
    <div class="load-orb load-orb-3"></div>
    <div class="load-particles" id="load-particles"></div>
    <!-- Corner accents -->
    <div class="load-corner load-corner-tl"></div>
    <div class="load-corner load-corner-tr"></div>
    <div class="load-corner load-corner-bl"></div>
    <div class="load-corner load-corner-br"></div>

    <!-- Large decorative SVG leaf -->
    <svg class="load-deco" style="top:-80px;right:-80px;width:420px;transform:rotate(15deg)" viewBox="0 0 300 300" fill="none">
        <path d="M150 280 Q80 200 80 120 Q80 40 150 20 Q220 40 220 120 Q220 200 150 280Z" fill="#34d399"/>
        <path d="M150 280 Q130 180 150 100" stroke="#10b981" stroke-width="6" fill="none" opacity="0.5"/>
    </svg>
    <svg class="load-deco" style="bottom:-100px;left:-100px;width:500px;transform:rotate(-20deg)" viewBox="0 0 300 300" fill="none">
        <path d="M150 280 Q80 200 80 120 Q80 40 150 20 Q220 40 220 120 Q220 200 150 280Z" fill="#10b981"/>
    </svg>

    <!-- Main content -->
    <div class="load-logo-wrap">
        <!-- Animated globe icon -->
        <div class="load-globe-container">
            <div class="load-globe-ring"></div>
            <div class="load-globe-ring-2"></div>
            <div class="load-globe-dot"></div>
            <div class="load-icon-box">
                <!-- Animated SVG leaf/carbon icon -->
                <svg class="load-icon-svg" viewBox="0 0 68 68" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <radialGradient id="lg1" cx="40%" cy="30%" r="70%">
                            <stop offset="0%" stop-color="#6ee7b7"/>
                            <stop offset="100%" stop-color="#059669"/>
                        </radialGradient>
                    </defs>
                    <!-- Leaf -->
                    <path d="M34 58 Q10 42 10 22 Q10 6 34 4 Q58 6 58 22 Q58 42 34 58Z" fill="url(#lg1)">
                        <animate attributeName="d"
                            values="M34 58 Q10 42 10 22 Q10 6 34 4 Q58 6 58 22 Q58 42 34 58Z;M34 60 Q8 44 8 22 Q8 4 34 2 Q60 4 60 22 Q60 44 34 60Z;M34 58 Q10 42 10 22 Q10 6 34 4 Q58 6 58 22 Q58 42 34 58Z"
                            dur="3s" repeatCount="indefinite"/>
                    </path>
                    <!-- Stem -->
                    <path d="M34 56 Q26 44 22 32" stroke="#047857" stroke-width="2.5" stroke-linecap="round" fill="none"/>
                    <!-- CO2 text floating up -->
                    <text x="22" y="50" font-size="8" fill="rgba(255,255,255,0.6)" font-family="monospace" font-weight="bold" opacity="0">
                        CO₂
                        <animate attributeName="opacity" values="0;0.8;0" dur="2.5s" begin="0.5s" repeatCount="indefinite"/>
                        <animateTransform attributeName="transform" type="translate" values="0,0;-2,-18;-4,-36" dur="2.5s" begin="0.5s" repeatCount="indefinite"/>
                    </text>
                    <!-- Shine -->
                    <ellipse cx="26" cy="18" rx="6" ry="4" fill="rgba(255,255,255,0.25)" transform="rotate(-30 26 18)"/>
                </svg>
            </div>
        </div>

        <!-- Title -->
        <div class="load-text-wrap">
            <div class="load-title">My <span class="accent">Carbon</span></div>
            <div class="load-sub">Tracker · SMK Negeri 3 Jember</div>
        </div>

        <!-- Progress bar -->
        <div class="load-progress-wrap">
            <div class="load-bar-track">
                <div class="load-bar-fill" id="load-bar"></div>
            </div>
            <div class="load-status" id="load-status">Mempersiapkan dashboard...</div>
        </div>
    </div>

    <div class="load-tip">💡 Bersepeda 5 km sehari = hemat 400 kg CO₂ / tahun</div>
</div>


<!-- ============= ONBOARDING KUESIONER ============= -->
<div id="onboarding-screen" style="display:none;">
    <!-- BG orbs -->
    <div class="onboard-bg-orb" style="width:500px;height:500px;background:rgba(16,185,129,0.12);top:-150px;left:-150px;"></div>
    <div class="onboard-bg-orb" style="width:350px;height:350px;background:rgba(52,211,153,0.08);bottom:-100px;right:-100px;"></div>
    <!-- Hex grid overlay -->
    <div class="load-hex-grid" style="opacity:0.3;"></div>

    <div class="onboard-card">
        <!-- Progress dots -->
        <div class="onboard-progress-dots" id="onboard-dots">
            <div class="onboard-dot active" id="odot-0"></div>
            <div class="onboard-dot" id="odot-1"></div>
            <div class="onboard-dot" id="odot-2"></div>
        </div>

        <!-- Step 0: Q1 -->
        <div id="onboard-step-0" class="onboard-question">
            <div style="font-size:3rem;margin-bottom:16px;">🌍</div>
            <div style="font-size:11px;color:rgba(167,243,208,0.5);letter-spacing:3px;text-transform:uppercase;font-weight:700;margin-bottom:12px;">Pertanyaan 1 dari 2</div>
            <h2 style="font-family:'Space Grotesk',sans-serif;font-size:1.4rem;font-weight:800;color:#fff;line-height:1.3;margin-bottom:8px;">Seberapa sering kamu menggunakan kendaraan bermotor setiap hari?</h2>
            <p style="font-size:13px;color:rgba(167,243,208,0.55);margin-bottom:24px;">Pilih yang paling sesuai dengan kebiasaanmu</p>
            <div>
                <button class="onboard-option" onclick="selectOnboardAnswer(this, 0)"><span class="option-letter">A</span>Tidak pernah — saya jalan kaki/bersepeda</button>
                <button class="onboard-option" onclick="selectOnboardAnswer(this, 0)"><span class="option-letter">B</span>1–2 kali seminggu</button>
                <button class="onboard-option" onclick="selectOnboardAnswer(this, 0)"><span class="option-letter">C</span>Hampir setiap hari</button>
                <button class="onboard-option" onclick="selectOnboardAnswer(this, 0)"><span class="option-letter">D</span>Setiap hari, jarak jauh</button>
            </div>
            <button class="onboard-btn" onclick="goOnboardStep(1)">Lanjut →</button>
        </div>

        <!-- Step 1: Q2 -->
        <div id="onboard-step-1" class="onboard-question" style="display:none;opacity:0;">
            <div style="font-size:3rem;margin-bottom:16px;">💡</div>
            <div style="font-size:11px;color:rgba(167,243,208,0.5);letter-spacing:3px;text-transform:uppercase;font-weight:700;margin-bottom:12px;">Pertanyaan 2 dari 2</div>
            <h2 style="font-family:'Space Grotesk',sans-serif;font-size:1.4rem;font-weight:800;color:#fff;line-height:1.3;margin-bottom:8px;">Apa yang paling sering kamu lakukan untuk mengurangi jejak karbon?</h2>
            <p style="font-size:13px;color:rgba(167,243,208,0.55);margin-bottom:24px;">Kamu bisa memilih lebih dari satu kebiasaan baik!</p>
            <div>
                <button class="onboard-option" onclick="selectOnboardAnswer(this, 1)"><span class="option-letter">A</span>Memilah sampah & mendaur ulang</button>
                <button class="onboard-option" onclick="selectOnboardAnswer(this, 1)"><span class="option-letter">B</span>Menghemat listrik di rumah</button>
                <button class="onboard-option" onclick="selectOnboardAnswer(this, 1)"><span class="option-letter">C</span>Mengurangi konsumsi daging</button>
                <button class="onboard-option" onclick="selectOnboardAnswer(this, 1)"><span class="option-letter">D</span>Belum pernah memikirkannya</button>
            </div>
            <button class="onboard-btn" onclick="goOnboardStep(2)">Lanjut →</button>
        </div>

        <!-- Step 2: Referral -->
        <div id="onboard-step-2" class="onboard-question" style="display:none;opacity:0;">
            <div style="font-size:3rem;margin-bottom:16px;">🤝</div>
            <div style="font-size:11px;color:rgba(167,243,208,0.5);letter-spacing:3px;text-transform:uppercase;font-weight:700;margin-bottom:12px;">Langkah Terakhir</div>
            <h2 style="font-family:'Space Grotesk',sans-serif;font-size:1.4rem;font-weight:800;color:#fff;line-height:1.3;margin-bottom:8px;">Punya kode undangan dari teman?</h2>
            <p style="font-size:13px;color:rgba(167,243,208,0.55);margin-bottom:24px;">Masukkan kode referral untuk terhubung dengan akun temanmu dan mendapat bonus poin!</p>
            <input class="onboard-referral-input" type="text" id="onboard-referral" placeholder="Contoh: AVNI-2026" maxlength="12">
            <div id="onboard-referral-msg" style="min-height:20px;font-size:12px;margin-top:8px;color:#34d399;text-align:center;"></div>
            <button class="onboard-btn" onclick="finishOnboarding()">
                <i class="fa-solid fa-rocket" style="margin-right:8px;"></i> Mulai Petualanganku!
            </button>
            <span class="onboard-skip" onclick="finishOnboarding()">Lewati → masuk tanpa kode</span>
        </div>
    </div>
</div>

<!-- APP WRAPPER -->
<div id="app-wrapper" style="display:none;">
<div class="flex h-screen overflow-hidden relative">

    <!-- MOBILE OVERLAY -->
    <div class="overlay" id="overlay" onclick="closeSidebar()"></div>

    <!-- SIDEBAR -->
    <aside id="sidebar" class="w-72 bg-white border-r border-slate-100 flex flex-col shadow-2xl z-50 flex-shrink-0">
        <!-- Logo -->
        <div class="p-5 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl eco-bg flex items-center justify-center text-2xl shadow-md">🌿</div>
                <div>
                    <div class="heading-font text-xl font-bold text-green-800 leading-none">My Carbon</div>
                    <div class="text-[10px] tracking-[3px] text-slate-400 uppercase mt-0.5">Tracker • SMK 3</div>
                </div>
                <div class="ml-auto">
                    <span class="badge badge-green"><span class="pulse-dot w-2 h-2 bg-green-500 rounded-full inline-block"></span> Live</span>
                </div>
            </div>
        </div>

        <!-- Nav -->
        <nav class="flex-1 px-3 py-6 overflow-y-auto space-y-1">
            <a href="#" onclick="switchPage(0)" id="nav-0" class="sidebar-link flex items-center gap-3 px-4 py-3 text-slate-600 font-medium nav-active">
                <i class="fa-solid fa-gauge-high w-5 text-center"></i><span>Dashboard</span>
            </a>
            <a href="#" onclick="switchPage(1)" id="nav-1" class="sidebar-link flex items-center gap-3 px-4 py-3 text-slate-600 font-medium">
                <i class="fa-solid fa-calculator w-5 text-center"></i><span>Kalkulator Emisi</span>
                <span class="ml-auto badge badge-green">Utama</span>
            </a>
            <a href="#" onclick="switchPage(2)" id="nav-2" class="sidebar-link flex items-center gap-3 px-4 py-3 text-slate-600 font-medium">
                <i class="fa-solid fa-trophy w-5 text-center"></i><span>Leaderboard</span>
            </a>
            <a href="#" onclick="switchPage(3)" id="nav-3" class="sidebar-link flex items-center gap-3 px-4 py-3 text-slate-600 font-medium">
                <i class="fa-solid fa-medal w-5 text-center"></i><span>Sertifikat & Pencapaian</span>
            </a>
            <a href="#" onclick="switchPage(4)" id="nav-4" class="sidebar-link flex items-center gap-3 px-4 py-3 text-slate-600 font-medium">
                <i class="fa-solid fa-book-open w-5 text-center"></i><span>Edukasi</span>
            </a>
            <a href="#" onclick="switchPage(5)" id="nav-5" class="sidebar-link flex items-center gap-3 px-4 py-3 text-slate-600 font-medium">
                <i class="fa-solid fa-circle-user w-5 text-center"></i><span>Profil Saya</span>
            </a>
            <a href="#" onclick="switchPage(6)" id="nav-6" class="sidebar-link flex items-center gap-3 px-4 py-3 text-slate-600 font-medium">
                <i class="fa-solid fa-gear w-5 text-center"></i><span>Pengaturan</span>
            </a>
        </nav>

        <!-- Carbon saved widget -->
        <div class="px-4 pb-4">
            <div class="eco-bg-light border border-green-200 rounded-2xl p-4 text-center">
                <div class="text-3xl font-black text-green-700">1.248 <span class="text-lg font-semibold">kg</span></div>
                <div class="text-[11px] font-semibold text-green-600 tracking-widest uppercase mt-1">CO₂ Dihindari Bulan Ini</div>
                <div class="text-[10px] text-slate-400 mt-0.5">X-RPL 2 • Februari 2026</div>
            </div>
        </div>

        <!-- User -->
        <div class="p-4 border-t border-slate-100">
            <div class="flex items-center gap-3">
                <img src="https://picsum.photos/id/64/40/40" alt="User" class="w-10 h-10 rounded-2xl ring-2 ring-green-100 object-cover" id="sidebar-avatar">
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-bold truncate" id="sidebar-username">Avniela Putri</div>
                    <div class="text-xs text-slate-400">X RPL 2 • Pahlawan Karbon ⭐</div>
                </div>
                <button onclick="doLogout()" title="Logout" class="w-8 h-8 flex items-center justify-center rounded-xl hover:bg-red-50 text-slate-400 hover:text-red-500 transition" style="flex-shrink:0;">
                    <i class="fa-solid fa-right-from-bracket text-sm"></i>
                </button>
            </div>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col overflow-hidden">

        <!-- HEADER -->
        <header class="h-16 bg-white border-b border-slate-100 px-6 flex items-center gap-4 shadow-sm z-40 flex-shrink-0">
            <button onclick="toggleSidebar()" class="w-9 h-9 flex items-center justify-center rounded-xl hover:bg-slate-100 text-slate-500 md:hidden">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div>
                <div id="header-title" class="font-bold text-slate-800">Halo, Avniela! 🌱</div>
                <div id="header-sub" class="text-xs text-green-600 font-medium">Senin, 23 Februari 2026 • <span id="live-time"></span> WIB</div>
            </div>

            <div class="ml-auto flex items-center gap-3">
                <!-- Search -->
                <div class="relative hidden md:block">
                    <input type="text" placeholder="Cari aktivitas…" class="w-64 bg-slate-100 rounded-2xl py-2 pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-green-200 focus:bg-white transition">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-2.5 text-slate-400 text-sm"></i>
                </div>

                <!-- Notif -->
                <button onclick="showNotifDropdown()" class="relative w-9 h-9 flex items-center justify-center rounded-xl hover:bg-slate-100 text-slate-500">
                    <i class="fa-solid fa-bell"></i>
                    <span id="notif-badge" class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-[9px] flex items-center justify-center rounded-full font-bold">3</span>
                </button>

                <!-- Share -->
                <button onclick="showShareModal()" class="btn-primary text-sm px-5 py-2.5">
                    <i class="fa-solid fa-share-nodes text-sm"></i> Bagikan
                </button>

                <!-- Avatar -->
                <div class="flex items-center gap-2 cursor-pointer" onclick="switchPage(5)">
                    <div class="text-right hidden sm:block">
                        <div class="text-sm font-bold leading-tight">Avniela Putri</div>
                        <div class="text-[10px] text-green-500 font-semibold">Pahlawan Karbon ⭐</div>
                    </div>
                    <img src="https://picsum.photos/id/64/40/40" class="w-9 h-9 rounded-xl ring-2 ring-green-200 object-cover">
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="flex-1 overflow-auto" id="main-content">

            <!-- ========== PAGE 0: DASHBOARD ========== -->
            <div id="page-0" class="page p-6 space-y-8">
                <!-- Hero Banner -->
                <div class="eco-bg rounded-3xl p-8 text-white relative overflow-hidden">
                    <div class="relative z-10 max-w-xl">
                        <div class="text-green-300 text-xs tracking-[3px] uppercase font-mono font-bold mb-3">🌄 Selamat Pagi, Pahlawan!</div>
                        <h2 class="heading-font text-4xl font-bold leading-tight mb-3">
                            Kamu sudah hemat <span class="text-amber-300">42 kg CO₂</span> minggu ini!
                        </h2>
                        <p class="text-green-100 text-base leading-relaxed">Kelas X-RPL 2 berada di peringkat <strong class="text-white">#2</strong> nasional. Terus semangat!</p>
                        <div class="mt-7 flex flex-wrap gap-3">
                            <button onclick="switchPage(1)" class="bg-white text-green-800 px-7 py-3.5 rounded-2xl font-bold text-sm flex items-center gap-2 hover:scale-105 transition shadow-lg">
                                <i class="fa-solid fa-plus"></i> Tambah Data Hari Ini
                            </button>
                            <button onclick="switchPage(2)" class="bg-white/20 border border-white/30 text-white px-7 py-3.5 rounded-2xl font-semibold text-sm flex items-center gap-2 hover:bg-white/30 transition">
                                <i class="fa-solid fa-trophy"></i> Lihat Leaderboard
                            </button>
                        </div>
                    </div>
                    <!-- 3D Waving Character Container (Dashboard) -->
                    <div class="absolute right-0 top-0 bottom-0 w-64" id="dashboard-char-wrap">
                       
<div style="padding: 0; margin: 0; width: 300%; height: 400px; overflow: visible; position: relative; left: -100%;">
    <spline-viewer 
        url="https://prod.spline.design/asbIOu7BrL37EP7j/scene.splinecode" 
        style="width: 100%; height: 100%; display: block; transform: scale(1.6) translateX(-30%) translateY(-15%);">
    </spline-viewer>
</div>
                    </div>
                </div>

                <!-- Stats Row -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="card p-6">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="text-xs text-slate-400 uppercase tracking-wider font-semibold mb-1">Total Emisi</div>
                                <div class="text-3xl font-black text-slate-800">128<span class="text-base text-slate-400 ml-1">kg</span></div>
                            </div>
                            <div class="text-3xl">📉</div>
                        </div>
                        <div class="mt-3 flex items-center gap-1.5">
                            <span class="badge badge-green">-18%</span>
                            <span class="text-xs text-slate-400">dari bulan lalu</span>
                        </div>
                    </div>
                    <div class="card p-6">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="text-xs text-slate-400 uppercase tracking-wider font-semibold mb-1">Target Minggu</div>
                                <div class="text-3xl font-black text-green-600">75<span class="text-base ml-0.5">%</span></div>
                            </div>
                            <div class="text-3xl">🎯</div>
                        </div>
                        <div class="progress-bar mt-4">
                            <div class="progress-fill bg-green-500" style="width:75%"></div>
                        </div>
                    </div>
                    <div class="card p-6">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="text-xs text-slate-400 uppercase tracking-wider font-semibold mb-1">Peringkat</div>
                                <div class="text-3xl font-black text-amber-500">#2</div>
                            </div>
                            <div class="text-3xl">🏆</div>
                        </div>
                        <div class="text-xs text-slate-400 mt-3">XII TKJ 1 memimpin — 89 kg</div>
                    </div>
                    <div class="card p-6">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="text-xs text-slate-400 uppercase tracking-wider font-semibold mb-1">Streak</div>
                                <div class="text-3xl font-black text-purple-600">7<span class="text-base ml-1 text-slate-400">hari</span></div>
                            </div>
                            <div class="text-3xl">🔥</div>
                        </div>
                        <div class="mt-3"><span class="badge badge-purple">Jangan putus!</span></div>
                    </div>
                </div>

                <!-- News + Tips Row -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- News Carousel — standalone clean card, aligned right as main content -->
                    <div class="lg:col-span-2 card overflow-hidden" style="min-height:280px;">
                        <div class="p-5 pb-0 flex items-center justify-between">
                            <h3 class="font-bold text-slate-800 text-base">📰 Berita Lingkungan</h3>
                            <span class="badge badge-green">Terkini</span>
                        </div>
                        <div class="carousel-wrap mt-3 mx-5 mb-5 rounded-2xl overflow-hidden" id="news-carousel" style="height:210px;position:relative;">
                            <div class="carousel-track" id="carousel-track" style="height:100%"></div>
                            <button class="carousel-nav prev" onclick="carouselNav(-1)"><i class="fa-solid fa-chevron-left"></i></button>
                            <button class="carousel-nav next" onclick="carouselNav(1)"><i class="fa-solid fa-chevron-right"></i></button>
                            <div class="carousel-dots" id="carousel-dots"></div>
                        </div>
                    </div>

                    <!-- Daily Tips Widget -->
                    <div class="card p-6 flex flex-col" id="daily-tips-widget">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-xl eco-bg-light">💡</div>
                            <div>
                                <h3 class="font-bold text-slate-800">Tips Hemat Karbon</h3>
                                <div class="text-xs text-slate-400">Berganti otomatis</div>
                            </div>
                        </div>
                        <div class="flex-1 flex flex-col justify-between">
                            <div id="tip-content" style="transition:opacity 0.4s ease;">
                                <div id="tip-icon" class="text-5xl mb-4 text-center">🚲</div>
                                <p id="tip-text" class="text-slate-700 text-sm leading-relaxed text-center font-medium min-h-[60px]"></p>
                            </div>
                            <div class="mt-5">
                                <div class="flex justify-center gap-1.5 mb-3" id="tip-dots"></div>
                                <button onclick="nextTip()" class="w-full btn-outline text-sm py-2.5 justify-center">
                                    <i class="fa-solid fa-rotate-right"></i> Tips Berikutnya
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
                    <!-- Donut -->
                    <div class="card p-6 lg:col-span-2">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-slate-800">Pembagian Emisi</h3>
                            <span class="badge badge-green">Bulan ini</span>
                        </div>
                        <div class="flex justify-center">
                            <div class="relative w-52 h-52">
                                <svg class="w-52 h-52 -rotate-90" viewBox="0 0 42 42">
                                    <circle cx="21" cy="21" r="15.915" fill="transparent" stroke="#e2e8f0" stroke-width="5.5"/>
                                    <circle cx="21" cy="21" r="15.915" fill="transparent" stroke="#10b981" stroke-width="5.5"
                                        stroke-dasharray="53 47" stroke-dashoffset="0"/>
                                    <circle cx="21" cy="21" r="15.915" fill="transparent" stroke="#f59e0b" stroke-width="5.5"
                                        stroke-dasharray="27 73" stroke-dashoffset="-53"/>
                                    <circle cx="21" cy="21" r="15.915" fill="transparent" stroke="#3b82f6" stroke-width="5.5"
                                        stroke-dasharray="20 80" stroke-dashoffset="-80"/>
                                </svg>
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <div class="text-4xl font-black">128</div>
                                    <div class="text-xs text-slate-400">kg CO₂</div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 space-y-2">
                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center gap-2"><div class="w-3 h-3 bg-green-500 rounded-full"></div><span class="text-slate-600">Transportasi</span></div>
                                <span class="font-bold">68 kg <span class="text-slate-400 font-normal">53%</span></span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center gap-2"><div class="w-3 h-3 bg-amber-400 rounded-full"></div><span class="text-slate-600">Energi Listrik</span></div>
                                <span class="font-bold">35 kg <span class="text-slate-400 font-normal">27%</span></span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center gap-2"><div class="w-3 h-3 bg-blue-500 rounded-full"></div><span class="text-slate-600">Makanan</span></div>
                                <span class="font-bold">25 kg <span class="text-slate-400 font-normal">20%</span></span>
                            </div>
                        </div>
                    </div>

                    <!-- Bar Chart -->
                    <div class="card p-6 lg:col-span-3">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-slate-800">Tren Emisi 7 Hari Terakhir</h3>
                            <div class="flex gap-1">
                                <button class="tab-btn tab-active px-3 py-1 text-xs" onclick="chartPeriod(this,'minggu')">Minggu</button>
                                <button class="tab-btn px-3 py-1 text-xs" onclick="chartPeriod(this,'bulan')">Bulan</button>
                            </div>
                        </div>
                        <div class="h-48 flex items-end gap-3 pt-4" id="bar-chart">
                            <!-- Bars rendered by JS -->
                        </div>
                        <div class="flex justify-between text-xs text-slate-400 mt-2 px-1" id="bar-labels"></div>
                    </div>
                </div>

                <!-- Recent Activities -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-bold text-slate-800">Aktivitas Terbaru</h3>
                        <button onclick="switchPage(1)" class="text-green-600 text-sm font-semibold flex items-center gap-1 hover:underline">Tambah baru <i class="fa-solid fa-arrow-right text-xs"></i></button>
                    </div>
                    <div id="activity-list" class="space-y-2">
                        <!-- Rendered by JS -->
                    </div>
                </div>
            </div>

            <!-- ========== PAGE 1: KALKULATOR EMISI ========== -->
            <div id="page-1" class="hidden page p-6">
                <div class="max-w-3xl mx-auto space-y-6">
                    <!-- 3D Header -->
                    <div class="rounded-3xl relative overflow-hidden text-center" style="height:160px;background:linear-gradient(135deg,#064e3b 0%,#065f46 50%,#10b981 100%);">
                        <canvas id="calc-hero-canvas" style="position:absolute;inset:0;width:100%;height:100%;opacity:0.7;"></canvas>
                        <div style="position:absolute;inset:0;display:flex;flex-direction:column;justify-content:center;align-items:center;z-index:2;pointer-events:none;padding:20px;">
                            <div class="inline-flex items-center gap-2" style="background:rgba(255,255,255,0.15);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,0.2);padding:4px 16px;border-radius:999px;margin-bottom:8px;">
                                <i class="fa-solid fa-calculator" style="color:#a7f3d0;font-size:12px;"></i>
                                <span style="font-size:10px;font-weight:800;color:#a7f3d0;letter-spacing:3px;text-transform:uppercase;">Kalkulator Real-Time</span>
                            </div>
                            <h1 class="heading-font" style="font-size:1.9rem;font-weight:800;color:#fff;">Hitung Jejak Karbonmu</h1>
                            <p style="color:rgba(167,243,208,0.8);font-size:12px;margin-top:4px;">Isi semua kategori, lalu simpan data harianmu</p>
                        </div>
                    </div>

                    <!-- TOTAL SUMMARY STICKY -->
                    <div class="card p-5 eco-bg-light border-green-200 sticky top-4 z-10">
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div>
                                <div class="text-xs font-bold text-green-700 uppercase tracking-widest">Total Emisi Hari Ini</div>
                                <div class="flex items-baseline gap-2 mt-1">
                                    <span id="grand-total" class="text-5xl font-black text-green-800">0.0</span>
                                    <span class="text-xl text-green-600">kg CO₂</span>
                                </div>
                                <div id="total-status" class="text-sm text-slate-500 mt-1">Mulai isi data di bawah ini</div>
                            </div>
                            <div class="flex gap-2 flex-wrap justify-center">
                                <button onclick="resetKalkulator()" class="btn-outline text-sm px-4 py-2.5">
                                    <i class="fa-solid fa-rotate-left"></i> Reset
                                </button>
                                <button onclick="saveData()" class="btn-primary text-sm px-6 py-2.5">
                                    <i class="fa-solid fa-floppy-disk"></i> Simpan Data
                                </button>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="progress-bar" style="height:6px">
                                <div id="grand-bar" class="progress-fill bg-green-500" style="width:0%"></div>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-400 mt-1">
                                <span>0 kg</span><span>Target: ≤ 20 kg/hari</span><span>50 kg</span>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION: TRANSPORTASI -->
                    <div class="card p-6">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 bg-green-100 rounded-2xl flex items-center justify-center text-xl">🚗</div>
                            <div>
                                <h3 class="font-bold text-slate-800">Transportasi</h3>
                                <div class="text-xs text-slate-400">Kendaraan & perjalanan harianmu</div>
                            </div>
                            <div class="ml-auto text-right">
                                <div class="text-xs text-slate-400">Emisi</div>
                                <div id="trans-result" class="font-bold text-green-700">0.0 kg</div>
                            </div>
                        </div>

                        <div class="space-y-5">
                            <!-- Motor -->
                            <div class="bg-slate-50 rounded-2xl p-4">
                                <label class="text-sm font-semibold text-slate-700 flex items-center gap-2 mb-3">
                                    🛵 Jarak naik motor/mobil
                                    <span class="badge badge-green text-[10px]">0.21 kg/km</span>
                                </label>
                                <div class="flex items-center gap-4">
                                    <input type="range" min="0" max="150" value="0" id="s-km" class="flex-1" oninput="updateCalc()">
                                    <div class="flex items-center gap-2">
                                        <input type="number" id="n-km" min="0" max="999" value="0" class="w-20 text-center text-base py-2 px-2" oninput="syncRange('s-km','n-km');updateCalc()">
                                        <span class="text-sm text-slate-400 font-medium">km</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="text-xs text-slate-500 mb-1 block mt-3">Jenis kendaraan</label>
                                    <select id="vehicle-type" onchange="updateCalc()">
                                        <option value="0.21">🛵 Motor Bensin (0.21 kg/km)</option>
                                        <option value="0.41">🚗 Mobil Bensin (0.41 kg/km)</option>
                                        <option value="0.15">⚡ Motor Listrik (0.15 kg/km)</option>
                                        <option value="0.18">🚌 Angkot/Bus (0.18 kg/km)</option>
                                        <option value="0.0">🚶 Jalan/Sepeda (0 kg/km)</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Ojek online -->
                            <div class="bg-slate-50 rounded-2xl p-4">
                                <label class="text-sm font-semibold text-slate-700 flex items-center gap-2 mb-3">
                                    📱 Ojek online (Gojek/Grab)
                                    <span class="badge badge-amber text-[10px]">0.25 kg/trip</span>
                                </label>
                                <div class="flex items-center gap-4">
                                    <input type="range" min="0" max="10" value="0" id="s-ojek" class="flex-1" oninput="updateCalc()">
                                    <div class="flex items-center gap-2">
                                        <input type="number" id="n-ojek" min="0" max="99" value="0" class="w-20 text-center text-base py-2 px-2" oninput="syncRange('s-ojek','n-ojek');updateCalc()">
                                        <span class="text-sm text-slate-400 font-medium">trip</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION: ENERGI RUMAH -->
                    <div class="card p-6">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 bg-amber-100 rounded-2xl flex items-center justify-center text-xl">⚡</div>
                            <div>
                                <h3 class="font-bold text-slate-800">Energi Rumah</h3>
                                <div class="text-xs text-slate-400">Listrik & peralatan yang kamu gunakan</div>
                            </div>
                            <div class="ml-auto text-right">
                                <div class="text-xs text-slate-400">Emisi</div>
                                <div id="energy-result" class="font-bold text-amber-600">0.0 kg</div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- AC -->
                            <div class="bg-slate-50 rounded-2xl p-4">
                                <label class="text-sm font-semibold text-slate-700 mb-2 block">❄️ AC (jam pakai)</label>
                                <div class="flex items-center gap-3">
                                    <input type="range" min="0" max="24" value="0" id="s-ac" class="flex-1" oninput="updateCalc()">
                                    <input type="number" id="n-ac" min="0" max="24" value="0" class="w-16 text-center text-sm py-2 px-2" oninput="syncRange('s-ac','n-ac');updateCalc()">
                                    <span class="text-xs text-slate-400">jam</span>
                                </div>
                                <div class="text-[11px] text-slate-400 mt-1">1 jam AC ≈ 0.8 kg CO₂</div>
                            </div>

                            <!-- Lampu -->
                            <div class="bg-slate-50 rounded-2xl p-4">
                                <label class="text-sm font-semibold text-slate-700 mb-2 block">💡 Lampu (jam menyala)</label>
                                <div class="flex items-center gap-3">
                                    <input type="range" min="0" max="24" value="0" id="s-lamp" class="flex-1" oninput="updateCalc()">
                                    <input type="number" id="n-lamp" min="0" max="24" value="0" class="w-16 text-center text-sm py-2 px-2" oninput="syncRange('s-lamp','n-lamp');updateCalc()">
                                    <span class="text-xs text-slate-400">jam</span>
                                </div>
                                <div class="text-[11px] text-slate-400 mt-1">1 jam lampu ≈ 0.05 kg CO₂</div>
                            </div>

                            <!-- TV/komputer -->
                            <div class="bg-slate-50 rounded-2xl p-4">
                                <label class="text-sm font-semibold text-slate-700 mb-2 block">📺 TV/Komputer (jam)</label>
                                <div class="flex items-center gap-3">
                                    <input type="range" min="0" max="24" value="0" id="s-tv" class="flex-1" oninput="updateCalc()">
                                    <input type="number" id="n-tv" min="0" max="24" value="0" class="w-16 text-center text-sm py-2 px-2" oninput="syncRange('s-tv','n-tv');updateCalc()">
                                    <span class="text-xs text-slate-400">jam</span>
                                </div>
                                <div class="text-[11px] text-slate-400 mt-1">1 jam TV ≈ 0.1 kg CO₂</div>
                            </div>

                            <!-- Sumber listrik -->
                            <div class="bg-slate-50 rounded-2xl p-4">
                                <label class="text-sm font-semibold text-slate-700 mb-2 block">🔌 Sumber Listrik</label>
                                <select id="power-source" onchange="updateCalc()">
                                    <option value="1">PLN Nasional (×1.0)</option>
                                    <option value="0.07">Panel Surya Penuh (×0.07)</option>
                                    <option value="0.5">Panel Surya Parsial (×0.5)</option>
                                </select>
                                <div class="text-[11px] text-slate-400 mt-1">Faktor emisi listrik PLN ≈ 0.7 kg/kWh</div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION: MAKANAN & SAMPAH -->
                    <div class="card p-6">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 bg-blue-100 rounded-2xl flex items-center justify-center text-xl">🍽️</div>
                            <div>
                                <h3 class="font-bold text-slate-800">Makanan & Sampah</h3>
                                <div class="text-xs text-slate-400">Pola makan dan pengelolaan sampah</div>
                            </div>
                            <div class="ml-auto text-right">
                                <div class="text-xs text-slate-400">Emisi</div>
                                <div id="food-result" class="font-bold text-blue-600">0.0 kg</div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Daging sapi -->
                            <div class="bg-slate-50 rounded-2xl p-4">
                                <label class="text-sm font-semibold text-slate-700 flex items-center gap-2 mb-2">
                                    🥩 Daging Sapi (porsi)
                                    <span class="badge badge-red text-[10px]">27 kg/kg</span>
                                </label>
                                <div class="flex items-center gap-3">
                                    <input type="range" min="0" max="5" value="0" id="s-beef" step="0.5" class="flex-1" oninput="updateCalc()">
                                    <input type="number" id="n-beef" min="0" max="10" value="0" step="0.5" class="w-16 text-center text-sm py-2 px-2" oninput="syncRange('s-beef','n-beef');updateCalc()">
                                    <span class="text-xs text-slate-400">porsi</span>
                                </div>
                                <div class="text-[11px] text-slate-400 mt-1">1 porsi sapi ≈ 2.5 kg CO₂</div>
                            </div>

                            <!-- Ayam -->
                            <div class="bg-slate-50 rounded-2xl p-4">
                                <label class="text-sm font-semibold text-slate-700 flex items-center gap-2 mb-2">
                                    🍗 Daging Ayam (porsi)
                                    <span class="badge badge-blue text-[10px]">Rendah</span>
                                </label>
                                <div class="flex items-center gap-3">
                                    <input type="range" min="0" max="5" value="0" id="s-chicken" step="0.5" class="flex-1" oninput="updateCalc()">
                                    <input type="number" id="n-chicken" min="0" max="10" value="0" step="0.5" class="w-16 text-center text-sm py-2 px-2" oninput="syncRange('s-chicken','n-chicken');updateCalc()">
                                    <span class="text-xs text-slate-400">porsi</span>
                                </div>
                                <div class="text-[11px] text-slate-400 mt-1">1 porsi ayam ≈ 0.7 kg CO₂</div>
                            </div>

                            <!-- Sampah plastik -->
                            <div class="bg-slate-50 rounded-2xl p-4">
                                <label class="text-sm font-semibold text-slate-700 mb-2 block">🛍️ Sampah Plastik (kantong)</label>
                                <div class="flex items-center gap-3">
                                    <input type="range" min="0" max="20" value="0" id="s-plastic" class="flex-1" oninput="updateCalc()">
                                    <input type="number" id="n-plastic" min="0" max="99" value="0" class="w-16 text-center text-sm py-2 px-2" oninput="syncRange('s-plastic','n-plastic');updateCalc()">
                                    <span class="text-xs text-slate-400">kantong</span>
                                </div>
                                <div class="text-[11px] text-slate-400 mt-1">1 kantong plastik ≈ 0.02 kg CO₂</div>
                            </div>

                            <!-- Vegetarian bonus -->
                            <div class="bg-slate-50 rounded-2xl p-4">
                                <label class="text-sm font-semibold text-slate-700 mb-2 block">🥗 Porsi Sayur/Buah</label>
                                <div class="flex items-center gap-3">
                                    <input type="range" min="0" max="10" value="0" id="s-veg" class="flex-1" oninput="updateCalc()">
                                    <input type="number" id="n-veg" min="0" max="99" value="0" class="w-16 text-center text-sm py-2 px-2" oninput="syncRange('s-veg','n-veg');updateCalc()">
                                    <span class="text-xs text-slate-400">porsi</span>
                                </div>
                                <div class="text-[11px] text-green-600 mt-1">🎉 Setiap porsi sayur: -0.1 kg CO₂</div>
                            </div>
                        </div>
                    </div>

                    <!-- TIPS BOX -->
                    <div id="eco-tips" class="card p-5 border-green-200 eco-bg-light hidden">
                        <div class="flex gap-3 items-start">
                            <div class="text-2xl">💡</div>
                            <div>
                                <div class="font-bold text-green-800">Tips Hemat Emisi</div>
                                <div id="tips-text" class="text-sm text-green-700 mt-1"></div>
                            </div>
                        </div>
                    </div>

                    <!-- 3D Eco Animation for Kalkulator -->
                    <div class="card overflow-hidden" style="height:220px;position:relative;background:linear-gradient(135deg,#f0fdf4,#ecfdf5);">
                        <spline-viewer url="https://prod.spline.design/D3ak78AbIP1UHXN3/scene.splinecode" style="width:100%; height:100%; position:absolute; inset:0;"></spline-viewer>
                        <div style="position:absolute;bottom:16px;left:50%;transform:translateX(-50%);background:rgba(255,255,255,0.85);backdrop-filter:blur(8px);border-radius:999px;padding:6px 16px;font-size:11px;font-weight:700;color:#065f46;white-space:nowrap;z-index:2;">
                            
                        </div>
                    </div>

                    <!-- SAVE BUTTON BOTTOM -->
                    <div class="flex justify-end gap-3 pb-4">
                        <button onclick="resetKalkulator()" class="btn-outline">
                            <i class="fa-solid fa-rotate-left"></i> Reset
                        </button>
                        <button onclick="saveData()" class="btn-primary px-8 py-4 text-base">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan & Lihat Hasil
                        </button>
                    </div>
                </div>
            </div>

            <!-- ========== PAGE 2: LEADERBOARD ========== -->
            <div id="page-2" class="hidden page p-6">
                <div class="max-w-4xl mx-auto space-y-6">
                    <!-- ★ ECO HERO BANNER — Eco Character moved to TOP PROMINENTLY ★ -->
                    <div style="position:relative;border-radius:28px;overflow:hidden;background:linear-gradient(135deg,#060f0a 0%,#022c1a 40%,#034a28 100%);border:1px solid rgba(52,211,153,0.18);box-shadow:0 20px 60px rgba(0,0,0,0.4);" class="lb-eco-hero-wrap">
                        <!-- 3D canvas (same eco-char-canvas) -->
                        <canvas id="eco-char-canvas" style="width:100%;height:320px;display:block;"></canvas>
                        <!-- Overlay gradient bottom fade -->
                        <div style="position:absolute;bottom:0;left:0;right:0;height:120px;background:linear-gradient(to top,rgba(6,15,10,0.9),transparent);pointer-events:none;z-index:3;"></div>

                        <!-- Top label row -->
                        <div style="position:absolute;top:0;left:0;right:0;padding:18px 20px;display:flex;align-items:center;justify-content:space-between;z-index:6;background:linear-gradient(to bottom,rgba(0,0,0,0.55),transparent);">
                            <div>
                                <div style="font-size:10px;color:#6ee7b7;font-weight:800;letter-spacing:3px;text-transform:uppercase;">Eco Hero 3D</div>
                                <div style="font-size:16px;color:#fff;font-weight:700;margin-top:2px;">Karakter Peduli Lingkungan</div>
                            </div>
                            <!-- Mode switcher -->
                            <div style="display:flex;gap:8px;">
                                <button onclick="switchEcoChar(0)" id="eco-btn-0" title="Bersepeda"
                                    style="width:40px;height:40px;border-radius:50%;border:2px solid rgba(52,211,153,0.8);background:rgba(52,211,153,0.25);font-size:18px;cursor:pointer;transition:transform .3s cubic-bezier(0.34,1.56,0.64,1),box-shadow .3s;display:flex;align-items:center;justify-content:center;"
                                    onmouseenter="this.style.transform='scale(1.25)';this.style.boxShadow='0 0 18px rgba(52,211,153,0.6)'"
                                    onmouseleave="this.style.transform='scale(1)';this.style.boxShadow=''">🚲</button>
                                <button onclick="switchEcoChar(1)" id="eco-btn-1" title="Menanam Pohon"
                                    style="width:40px;height:40px;border-radius:50%;border:2px solid rgba(255,255,255,0.2);background:rgba(255,255,255,0.07);font-size:18px;cursor:pointer;transition:transform .3s cubic-bezier(0.34,1.56,0.64,1),box-shadow .3s;display:flex;align-items:center;justify-content:center;"
                                    onmouseenter="this.style.transform='scale(1.25)';this.style.boxShadow='0 0 18px rgba(52,211,153,0.5)'"
                                    onmouseleave="this.style.transform='scale(1)';this.style.boxShadow=''">🌱</button>
                                <button onclick="switchEcoChar(2)" id="eco-btn-2" title="Daur Ulang"
                                    style="width:40px;height:40px;border-radius:50%;border:2px solid rgba(255,255,255,0.2);background:rgba(255,255,255,0.07);font-size:18px;cursor:pointer;transition:transform .3s cubic-bezier(0.34,1.56,0.64,1),box-shadow .3s;display:flex;align-items:center;justify-content:center;"
                                    onmouseenter="this.style.transform='scale(1.25)';this.style.boxShadow='0 0 18px rgba(52,211,153,0.5)'"
                                    onmouseleave="this.style.transform='scale(1)';this.style.boxShadow=''">♻️</button>
                            </div>
                        </div>

                        <!-- Bottom overlay: activity label + leaderboard title -->
                        <div style="position:absolute;bottom:16px;left:0;right:0;display:flex;align-items:flex-end;justify-content:space-between;padding:0 20px;z-index:6;">
                            <div>
                                <div id="eco-char-label" style="display:inline-block;background:rgba(0,0,0,0.55);backdrop-filter:blur(14px);border:1px solid rgba(52,211,153,0.4);border-radius:999px;padding:7px 20px;font-size:12px;font-weight:700;color:#a7f3d0;letter-spacing:1px;">
                                    🚲 Bersepeda — Nol Emisi Karbon!
                                </div>
                                <div style="margin-top:8px;font-size:10px;color:rgba(167,243,208,0.45);letter-spacing:1px;">Hover ikon untuk interaksi</div>
                                <!-- Eco Guide Click Button -->
                                <div style="margin-top:12px;">
                                    <button id="eco-guide-btn" onclick="showEcoGuideTip()" 
                                        style="background:rgba(52,211,153,0.2);border:1.5px solid rgba(52,211,153,0.5);border-radius:999px;padding:8px 18px;font-size:11px;font-weight:700;color:#34d399;cursor:pointer;transition:all .3s cubic-bezier(0.34,1.56,0.64,1);display:flex;align-items:center;gap:8px;"
                                        onmouseenter="this.style.transform='scale(1.08)';this.style.background='rgba(52,211,153,0.35)';this.style.boxShadow='0 0 20px rgba(52,211,153,0.4)'"
                                        onmouseleave="this.style.transform='scale(1)';this.style.background='rgba(52,211,153,0.2)';this.style.boxShadow=''">
                                        💬 Klik Karakter untuk Tips Eco!
                                    </button>
                                </div>
                            </div>
                            <div style="text-align:right;">
                                <div style="color:rgba(167,243,208,0.7);font-size:10px;letter-spacing:4px;text-transform:uppercase;font-weight:700;">🏆 Klasemen Kelas</div>
                                <div class="heading-font" style="font-size:2rem;font-weight:800;color:#fff;line-height:1;">Eco-Leaderboard</div>
                                <div style="color:rgba(167,243,208,0.6);font-size:12px;margin-top:2px;">Emisi rendah = peringkat tinggi!</div>
                            </div>
                        </div>
                    </div>

                    <!-- Period Filter -->
                    <div class="flex justify-center gap-2">
                        <button class="tab-btn tab-active px-5" onclick="lbFilter(this,'minggu')">Minggu Ini</button>
                        <button class="tab-btn px-5" onclick="lbFilter(this,'bulan')">Bulan Ini</button>
                        <button class="tab-btn px-5" onclick="lbFilter(this,'total')">All Time</button>
                    </div>

                    <!-- Podium -->
                    <div class="flex flex-col sm:flex-row items-end justify-center gap-6 py-4">
                        <!-- 2nd -->
                        <div class="text-center order-2 sm:order-1">
                            <div class="w-24 h-24 bg-gradient-to-b from-slate-300 to-slate-400 rounded-full flex items-center justify-center text-5xl mx-auto shadow-lg border-4 border-white">🥈</div>
                            <div class="mt-3">
                                <div class="font-bold text-lg text-slate-800">X RPL 2</div>
                                <div class="text-green-600 font-semibold">128 kg CO₂</div>
                                <span class="badge badge-green mt-1">Kelas Kamu!</span>
                            </div>
                        </div>
                        <!-- 1st -->
                        <div class="text-center order-1 sm:order-2 -mt-4">
                            <div class="w-32 h-32 bg-gradient-to-b from-amber-300 to-amber-500 rounded-full flex items-center justify-center text-6xl mx-auto shadow-2xl border-4 border-white">🥇</div>
                            <div class="mt-3">
                                <div class="font-bold text-2xl text-slate-800">XII TKJ 1</div>
                                <div class="text-green-600 font-bold text-lg">89 kg CO₂</div>
                                <span class="badge badge-amber mt-1">Juara!</span>
                            </div>
                        </div>
                        <!-- 3rd -->
                        <div class="text-center order-3">
                            <div class="w-24 h-24 bg-gradient-to-b from-orange-400 to-orange-600 rounded-full flex items-center justify-center text-5xl mx-auto shadow-lg border-4 border-white">🥉</div>
                            <div class="mt-3">
                                <div class="font-bold text-lg text-slate-800">XI DPIB 3</div>
                                <div class="text-green-600 font-semibold">145 kg CO₂</div>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="card overflow-hidden">
                        <div class="p-4 bg-green-50 border-b border-green-100 flex items-center justify-between">
                            <h3 class="font-bold text-slate-800">Semua Kelas</h3>
                            <span class="text-xs text-slate-400">Update: 23 Feb 2026</span>
                        </div>
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-slate-50 text-xs uppercase text-slate-400 font-semibold tracking-wider">
                                    <th class="p-4 text-left">Rank</th>
                                    <th class="p-4 text-left">Kelas</th>
                                    <th class="p-4 text-left hidden sm:table-cell">Siswa</th>
                                    <th class="p-4 text-left">Total CO₂</th>
                                    <th class="p-4 text-left hidden md:table-cell">Progress</th>
                                    <th class="p-4 text-left">Δ Bulan</th>
                                </tr>
                            </thead>
                            <tbody id="lb-table">
                            </tbody>
                        </table>
                    </div>

                    <!-- Leaderboard Quick Stats -->
                    <div class="grid grid-cols-3 gap-4">
                        <div class="card p-5 text-center" style="background:linear-gradient(135deg,#ecfdf5,#d1fae5);">
                            <div class="text-3xl mb-1">🌍</div>
                            <div class="text-2xl font-black text-green-700">12.4 <span class="text-sm font-semibold">ton</span></div>
                            <div class="text-xs text-slate-500 font-semibold uppercase tracking-wider mt-1">Total CO₂ Semua Kelas</div>
                        </div>
                        <div class="card p-5 text-center" style="background:linear-gradient(135deg,#fef3c7,#fde68a);">
                            <div class="text-3xl mb-1">🏆</div>
                            <div class="text-2xl font-black text-amber-700">6</div>
                            <div class="text-xs text-slate-500 font-semibold uppercase tracking-wider mt-1">Kelas Berpartisipasi</div>
                        </div>
                        <div class="card p-5 text-center" style="background:linear-gradient(135deg,#ede9fe,#ddd6fe);">
                            <div class="text-3xl mb-1">📉</div>
                            <div class="text-2xl font-black text-purple-700">-18%</div>
                            <div class="text-xs text-slate-500 font-semibold uppercase tracking-wider mt-1">Turun dari Bulan Lalu</div>
                        </div>
                    </div>

                    <!-- My Rank Card -->
                    <div class="card p-5 eco-bg-light border-green-200">
                        <div class="flex items-center gap-4">
                            <div class="text-4xl">👤</div>
                            <div>
                                <div class="text-xs font-bold text-green-700 uppercase tracking-widest">Posisimu Saat Ini</div>
                                <div class="font-black text-2xl text-slate-800">X RPL 2 — Peringkat #2</div>
                                <div class="text-sm text-slate-500">Butuh 39 kg lebih rendah untuk jadi juara!</div>
                            </div>
                            <button onclick="switchPage(1)" class="ml-auto btn-primary text-sm px-4 py-2.5 hidden sm:flex">
                                Kurangi Emisi <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- ========== PAGE 3: SERTIFIKAT ========== -->
            <div id="page-3" class="hidden page p-6">
                <div class="max-w-5xl mx-auto space-y-6">
                    <div class="text-center">
                        <div class="text-5xl mb-2">🎖️</div>
                        <h1 class="heading-font text-3xl font-bold">Sertifikat & Pencapaian</h1>
                        <p class="text-slate-500 text-sm mt-1">Kumpulkan semua badge dan bagikan ke media sosialmu!</p>
                    </div>

                    <!-- Progress Overview -->
                    <div class="card p-5">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-bold">Progress Koleksi</h3>
                            <span class="font-bold text-green-600">3/8 Badge</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill bg-green-500" style="width:37.5%"></div>
                        </div>
                        <div class="text-xs text-slate-400 mt-2">5 badge lagi untuk mendapatkan sertifikat eksklusif!</div>
                    </div>

                    <!-- Badge Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <!-- Unlocked badges -->
                        <div class="cert-card p-6 text-center card">
                            <div class="text-6xl mb-3">🏅</div>
                            <h3 class="font-bold text-slate-800">Pahlawan Karbon</h3>
                            <p class="text-slate-500 text-xs mt-1 mb-3">Hemat >100 kg CO₂ dalam sebulan</p>
                            <span class="badge badge-amber">Gold</span>
                            <div class="mt-4 space-y-2">
                                <button onclick="downloadCert('Pahlawan Karbon')" class="btn-primary w-full text-xs py-2.5 justify-center">
                                    <i class="fa-solid fa-download"></i> Download
                                </button>
                                <button onclick="shareAchievement('Pahlawan Karbon')" class="btn-outline w-full text-xs py-2 justify-center">
                                    <i class="fa-brands fa-instagram"></i> Share IG
                                </button>
                            </div>
                        </div>

                        <div class="cert-card p-6 text-center card">
                            <div class="text-6xl mb-3">🔥</div>
                            <h3 class="font-bold text-slate-800">Streak Master</h3>
                            <p class="text-slate-500 text-xs mt-1 mb-3">Tracking 7 hari berturut-turut</p>
                            <span class="badge badge-purple">Silver</span>
                            <div class="mt-4 space-y-2">
                                <button onclick="downloadCert('Streak Master')" class="btn-primary w-full text-xs py-2.5 justify-center">
                                    <i class="fa-solid fa-download"></i> Download
                                </button>
                                <button onclick="shareAchievement('Streak Master')" class="btn-outline w-full text-xs py-2 justify-center">
                                    <i class="fa-brands fa-instagram"></i> Share IG
                                </button>
                            </div>
                        </div>

                        <div class="cert-card p-6 text-center card">
                            <div class="text-6xl mb-3">🌱</div>
                            <h3 class="font-bold text-slate-800">Eco Newbie</h3>
                            <p class="text-slate-500 text-xs mt-1 mb-3">Pertama kali mencatat jejak karbon</p>
                            <span class="badge badge-green">Bronze</span>
                            <div class="mt-4 space-y-2">
                                <button onclick="downloadCert('Eco Newbie')" class="btn-primary w-full text-xs py-2.5 justify-center">
                                    <i class="fa-solid fa-download"></i> Download
                                </button>
                                <button onclick="shareAchievement('Eco Newbie')" class="btn-outline w-full text-xs py-2 justify-center">
                                    <i class="fa-brands fa-instagram"></i> Share IG
                                </button>
                            </div>
                        </div>

                        <!-- Locked -->
                        <div class="cert-card cert-locked p-6 text-center card">
                            <div class="text-6xl mb-3">🌍</div>
                            <h3 class="font-bold text-slate-800">Earth Guardian</h3>
                            <p class="text-slate-500 text-xs mt-1 mb-3">Ajak 5 temanmu bergabung</p>
                            <span class="badge badge-blue">Terkunci 🔒</span>
                            <div class="mt-4 bg-slate-100 rounded-2xl p-3">
                                <div class="text-xs text-slate-500 mb-1">Progress: 2/5 teman</div>
                                <div class="progress-bar" style="height:5px"><div class="progress-fill bg-blue-400" style="width:40%"></div></div>
                            </div>
                        </div>

                        <div class="cert-card cert-locked p-6 text-center card">
                            <div class="text-6xl mb-3">⚡</div>
                            <h3 class="font-bold text-slate-800">Energy Saver</h3>
                            <p class="text-slate-500 text-xs mt-1 mb-3">Hemat listrik <5 kWh selama 2 minggu</p>
                            <span class="badge badge-amber">Terkunci 🔒</span>
                            <div class="mt-4 bg-slate-100 rounded-2xl p-3">
                                <div class="text-xs text-slate-500 mb-1">Progress: 9/14 hari</div>
                                <div class="progress-bar" style="height:5px"><div class="progress-fill bg-amber-400" style="width:64%"></div></div>
                            </div>
                        </div>

                        <div class="cert-card cert-locked p-6 text-center card">
                            <div class="text-6xl mb-3">🚴</div>
                            <h3 class="font-bold text-slate-800">Zero Emission</h3>
                            <p class="text-slate-500 text-xs mt-1 mb-3">Gunakan kendaraan 0 emisi 5 hari</p>
                            <span class="badge badge-green">Terkunci 🔒</span>
                            <div class="mt-4 bg-slate-100 rounded-2xl p-3">
                                <div class="text-xs text-slate-500 mb-1">Progress: 2/5 hari</div>
                                <div class="progress-bar" style="height:5px"><div class="progress-fill bg-green-400" style="width:40%"></div></div>
                            </div>
                        </div>

                        <div class="cert-card cert-locked p-6 text-center card">
                            <div class="text-6xl mb-3">🥗</div>
                            <h3 class="font-bold text-slate-800">Plant Lover</h3>
                            <p class="text-slate-500 text-xs mt-1 mb-3">Makan vegetarian 10 hari berturut</p>
                            <span class="badge badge-purple">Terkunci 🔒</span>
                            <div class="mt-4 bg-slate-100 rounded-2xl p-3">
                                <div class="text-xs text-slate-500 mb-1">Progress: 4/10 hari</div>
                                <div class="progress-bar" style="height:5px"><div class="progress-fill bg-purple-400" style="width:40%"></div></div>
                            </div>
                        </div>

                        <div class="cert-card cert-locked p-6 text-center card">
                            <div class="text-6xl mb-3">♻️</div>
                            <h3 class="font-bold text-slate-800">Recycle Hero</h3>
                            <p class="text-slate-500 text-xs mt-1 mb-3">Daur ulang 20 kantong plastik</p>
                            <span class="badge badge-red">Terkunci 🔒</span>
                            <div class="mt-4 bg-slate-100 rounded-2xl p-3">
                                <div class="text-xs text-slate-500 mb-1">Progress: 7/20 kantong</div>
                                <div class="progress-bar" style="height:5px"><div class="progress-fill bg-red-400" style="width:35%"></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========== PAGE 4: EDUKASI ========== -->
            <div id="page-4" class="hidden page p-6">
                <div class="max-w-4xl mx-auto space-y-6">
                    <!-- 3D Hero Banner -->
                    <div class="rounded-3xl overflow-hidden relative" style="height:220px;background:linear-gradient(135deg,#022c22 0%,#064e3b 50%,#065f46 100%);">
                        <!-- Spline/Lottie 3D Hero Edukasi — ganti URL sesuai konten -->
                    <!-- <spline-viewer url="YOUR_SPLINE_EDUKASI_URL" style="position:absolute;inset:0;width:100%;height:100%;"></spline-viewer> -->
                    <div class="lottie-container" data-url="YOUR_LOTTIE_EDUKASI_URL" style="position:absolute;inset:0;width:100%;height:100%;">
                        <canvas id="edu-hero-canvas" style="position:absolute;inset:0;width:100%;height:100%;opacity:0.9;"></canvas>
                    </div>
                        <div style="position:absolute;inset:0;display:flex;flex-direction:column;justify-content:center;padding:32px;z-index:2;pointer-events:none;">
                            <div style="color:rgba(167,243,208,0.7);font-size:10px;letter-spacing:4px;text-transform:uppercase;font-weight:700;margin-bottom:8px;">🌿 Pusat Pembelajaran</div>
                            <h1 class="heading-font" style="font-size:2rem;font-weight:800;color:#fff;line-height:1.1;margin-bottom:8px;">Edukasi Gaya Hidup Hijau</h1>
                            <p style="color:rgba(167,243,208,0.8);font-size:13px;max-width:400px;">Pelajari cara mengurangi emisi karbon dalam kehidupan sehari-hari</p>
                        </div>
                        <button onclick="downloadAllModules()" class="btn-outline text-sm py-2 px-5" style="position:absolute;right:24px;bottom:24px;z-index:2;border-color:rgba(255,255,255,0.3);color:#fff;background:rgba(255,255,255,0.1);">
                            <i class="fa-solid fa-download"></i> Semua Materi
                        </button>
                    </div>

                    <!-- Progress Belajar -->
                    <div class="card p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-bold">Progress Pembelajaran</h3>
                            <span class="font-bold text-green-600">2/5 Modul</span>
                        </div>
                        <div class="progress-bar"><div class="progress-fill bg-green-500" style="width:40%"></div></div>
                    </div>

                    <!-- Module Cards -->
                    <div class="space-y-3" id="edu-modules">
                    </div>

                    <!-- 3D Interactive Earth (Edu Feature) -->
                    <div class="card overflow-hidden" style="height:260px;position:relative;background:linear-gradient(135deg,#022c22 0%,#064e3b 100%);">
                        <!-- Spline/Lottie Earth Visualization — ganti URL untuk animasi bumi 3D -->
                    <!-- <spline-viewer url="YOUR_SPLINE_EARTH_URL" style="position:absolute;inset:0;width:100%;height:100%;"></spline-viewer> -->
                    <div class="lottie-container" data-url="YOUR_LOTTIE_EARTH_URL" style="position:absolute;inset:0;width:100%;height:100%;">
                        <canvas id="edu-earth-canvas" style="position:absolute;inset:0;width:100%;height:100%;"></canvas>
                    </div>
                        <div style="position:absolute;inset:0;display:flex;flex-direction:column;justify-content:center;align-items:center;z-index:2;pointer-events:none;">
                            <div style="background:rgba(0,0,0,0.4);backdrop-filter:blur(10px);border:1px solid rgba(52,211,153,0.3);border-radius:20px;padding:16px 28px;text-align:center;">
                                <div style="color:#34d399;font-size:11px;font-weight:800;letter-spacing:3px;text-transform:uppercase;margin-bottom:4px;">🌍 Visualisasi Interaktif</div>
                                <div style="color:#fff;font-weight:800;font-size:16px;">Setiap Aksimu = Dampak Nyata</div>
                                <div style="color:rgba(167,243,208,0.6);font-size:12px;margin-top:4px;">Hover untuk interaksi • Partikel = molekul CO₂</div>
                            </div>
                        </div>
                    </div>

                    <!-- Kuis Mini -->
                    <div class="card p-6 eco-bg-light border-green-200">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="text-3xl">🧠</div>
                            <div>
                                <h3 class="font-bold text-green-800">Kuis Harian</h3>
                                <div class="text-xs text-slate-500">Uji pemahamanmu tentang emisi karbon</div>
                            </div>
                            <button onclick="startQuiz()" class="ml-auto btn-primary text-sm py-2 px-5">Mulai Kuis</button>
                        </div>
                        <div id="quiz-area" class="hidden"></div>
                    </div>
                </div>
            </div>

            <!-- ========== PAGE 5: PROFIL ========== -->
            <div id="page-5" class="hidden page p-6">
                <div class="max-w-3xl mx-auto space-y-6">
                    <!-- Profile Header -->
                    <div class="card p-8 text-center relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-32 eco-bg opacity-80"></div>
                        <div class="relative z-10">
                            <label class="avatar-upload-ring" for="avatar-upload" title="Klik untuk ganti foto">
                                <img src="https://picsum.photos/id/64/120/120" class="profile-avatar mx-auto" id="profile-avatar-img">
                                <div class="avatar-upload-btn">
                                    <i class="fa-solid fa-camera"></i>
                                </div>
                            </label>
                            <input type="file" id="avatar-upload" accept="image/*" class="hidden" onchange="handleAvatarUpload(this)">
                            <div class="text-xs text-green-600 mt-1 font-medium">📸 Klik foto untuk mengganti</div>
                            <div class="mt-4">
                                <h2 class="text-2xl font-black text-slate-800">Avniela Putri</h2>
                                <div class="text-slate-500 text-sm">X RPL 2 • SMK Negeri 3 Jember</div>
                                <div class="flex justify-center gap-2 mt-2">
                                    <span class="badge badge-green">Pahlawan Karbon ⭐</span>
                                    <span class="badge badge-amber">Streak 7 Hari 🔥</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stats Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="stat-box">
                            <div class="text-2xl font-black text-green-600">128</div>
                            <div class="text-xs text-slate-400 mt-1">kg CO₂ Bulan Ini</div>
                        </div>
                        <div class="stat-box">
                            <div class="text-2xl font-black text-amber-500">7</div>
                            <div class="text-xs text-slate-400 mt-1">Hari Streak</div>
                        </div>
                        <div class="stat-box">
                            <div class="text-2xl font-black text-purple-600">3</div>
                            <div class="text-xs text-slate-400 mt-1">Badge Diraih</div>
                        </div>
                        <div class="stat-box">
                            <div class="text-2xl font-black text-blue-600">#2</div>
                            <div class="text-xs text-slate-400 mt-1">Peringkat Kelas</div>
                        </div>
                    </div>

                    <!-- Edit Profil -->
                    <div class="card p-6">
                        <h3 class="font-bold text-slate-800 mb-4">Edit Profil</h3>
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="text-xs font-semibold text-slate-500 mb-1 block">Nama Lengkap</label>
                                    <input type="text" value="Avniela Putri" class="w-full border-2 border-slate-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 transition">
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-slate-500 mb-1 block">Kelas</label>
                                    <select class="w-full border-2 border-slate-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 transition">
                                        <option selected>X RPL 2</option>
                                        <option>X RPL 1</option>
                                        <option>XI TKJ 1</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-500 mb-1 block">Target Emisi Harian (kg CO₂)</label>
                                <input type="number" value="20" min="1" max="100" class="w-full border-2 border-slate-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 transition">
                            </div>
                            <button onclick="saveProfile()" class="btn-primary px-6 py-3">
                                <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>

                    <!-- Riwayat -->
                    <div class="card p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-slate-800">Riwayat 7 Hari Terakhir</h3>
                        </div>
                        <div class="space-y-2" id="history-list"></div>
                    </div>

                    <!-- Referral Code Section -->
                    <div class="card p-6">
                        <h3 class="font-bold text-slate-800 mb-4">🔗 Kode Undangan Saya</h3>
                        <div class="referral-code-box mb-4">
                            <div class="text-xs font-bold text-green-700 uppercase tracking-widest mb-2">Kode Unik Kamu</div>
                            <span class="referral-code-display" id="my-referral-code">AVNI-2026</span>
                            <div class="text-xs text-slate-400 mb-3">Bagikan kode ini ke teman-temanmu!</div>
                            <div class="flex justify-center gap-2 flex-wrap">
                                <button onclick="copyReferralCode()" class="btn-primary text-xs py-2 px-4">
                                    <i class="fa-solid fa-copy"></i> Salin Kode
                                </button>
                                <button onclick="shareReferralCode()" class="btn-outline text-xs py-2 px-4">
                                    <i class="fa-solid fa-share-nodes"></i> Bagikan
                                </button>
                            </div>
                        </div>
                        <!-- Friends who joined -->
                        <div class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-3">Teman yang Bergabung (2/5)</div>
                        <div class="space-y-2 mb-4" id="referral-friends-list">
                            <div class="flex items-center gap-3 bg-green-50 rounded-xl p-3">
                                <div class="w-8 h-8 rounded-xl bg-green-200 flex items-center justify-center text-sm font-bold text-green-700">R</div>
                                <div class="flex-1"><div class="text-sm font-semibold">Rizal F.</div><div class="text-xs text-slate-400">Bergabung 3 hari lalu</div></div>
                                <span class="badge badge-green text-xs">+10 poin</span>
                            </div>
                            <div class="flex items-center gap-3 bg-green-50 rounded-xl p-3">
                                <div class="w-8 h-8 rounded-xl bg-blue-100 flex items-center justify-center text-sm font-bold text-blue-700">S</div>
                                <div class="flex-1"><div class="text-sm font-semibold">Sinta A.</div><div class="text-xs text-slate-400">Bergabung 1 minggu lalu</div></div>
                                <span class="badge badge-green text-xs">+10 poin</span>
                            </div>
                            <div class="flex items-center gap-3 border-2 border-dashed border-slate-200 rounded-xl p-3 text-center justify-center">
                                <span class="text-xs text-slate-400">3 slot teman lagi tersedia...</span>
                            </div>
                        </div>
                        <!-- Enter someone else's referral -->
                        <div>
                            <div class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Masukkan Kode Teman</div>
                            <div class="flex gap-2">
                                <input type="text" id="enter-referral-input" placeholder="Contoh: RIZAL-2026" class="flex-1 border-2 border-slate-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 transition uppercase" maxlength="12" style="letter-spacing:2px;">
                                <button onclick="applyReferralCode()" class="btn-primary text-sm px-4 py-3">Apply</button>
                            </div>
                        </div>
                        <!-- Progress toward Earth Guardian -->
                        <div class="mt-4 bg-green-50 rounded-2xl p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-bold text-green-700">🌍 Misi: Ajak 5 Teman</span>
                                <span class="text-xs text-green-600 font-bold">2/5</span>
                            </div>
                            <div class="progress-bar"><div class="progress-fill bg-green-500" style="width:40%" id="referral-progress-bar"></div></div>
                            <div class="text-xs text-slate-400 mt-1">3 teman lagi untuk mendapatkan badge 🌍 Earth Guardian!</div>
                        </div>
                    </div>

                    <!-- Danger Zone -->
                    <div class="card p-5 border-red-100">
                        <h3 class="font-bold text-red-600 mb-3">⚠️ Zona Berbahaya</h3>
                        <button onclick="showToast('❌ Data tidak dihapus — demo mode aktif','#ef4444')" class="text-red-500 border-2 border-red-200 rounded-2xl px-5 py-2.5 text-sm font-semibold hover:bg-red-50 transition">
                            Hapus Semua Data Saya
                        </button>
                    </div>
                </div>
            </div>

            <!-- ========== PAGE 6: PENGATURAN ========== -->
            <div id="page-6" class="hidden page p-6">
                <div class="max-w-5xl mx-auto">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Settings Menu -->
                        <div class="card p-5">
                            <div class="flex items-center gap-3 mb-4 pb-4 border-b border-slate-100">
                                <div class="w-9 h-9 rounded-xl bg-green-50 flex items-center justify-center">
                                    <i class="fa-solid fa-sliders text-green-600"></i>
                                </div>
                                <span class="font-bold text-slate-800">Menu Pengaturan</span>
                            </div>
                            <div class="space-y-1" id="settings-menu">
                                <div class="settings-menu-item active" onclick="showSettingsSection('notif')">
                                    <i class="fa-solid fa-bell text-sm w-5 text-center"></i> Notifikasi
                                </div>
                                <div class="settings-menu-item" onclick="showSettingsSection('tema')">
                                    <i class="fa-solid fa-palette text-sm w-5 text-center text-slate-400"></i> Tema & Tampilan
                                </div>
                                <div class="settings-menu-item" onclick="showSettingsSection('keamanan')">
                                    <i class="fa-solid fa-shield-halved text-sm w-5 text-center text-slate-400"></i> Keamanan
                                </div>
                                <div class="settings-menu-item" onclick="showSettingsSection('tentang')">
                                    <i class="fa-solid fa-circle-info text-sm w-5 text-center text-slate-400"></i> Tentang Aplikasi
                                </div>
                            </div>
                        </div>

                        <!-- Settings Content -->
                        <div class="md:col-span-2 space-y-4">
                            <!-- Notifikasi -->
                            <div id="settings-notif" class="card p-6">
                                <div class="flex items-center gap-3 mb-6">
                                    <i class="fa-solid fa-bell text-green-600 text-xl"></i>
                                    <h2 class="font-bold text-xl text-slate-800">Pengaturan Notifikasi</h2>
                                </div>
                                <div class="space-y-5">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <div class="font-semibold text-slate-800">Notifikasi Email</div>
                                            <div class="text-sm text-slate-500">Kirim notifikasi penting melalui email</div>
                                        </div>
                                        <button class="settings-toggle on" onclick="this.classList.toggle('on')"></button>
                                    </div>
                                    <div class="h-px bg-slate-100"></div>
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <div class="font-semibold text-slate-800">Notifikasi Harian</div>
                                            <div class="text-sm text-slate-500">Pengingat untuk mencatat emisi setiap hari</div>
                                        </div>
                                        <button class="settings-toggle on" onclick="this.classList.toggle('on')"></button>
                                    </div>
                                    <div class="h-px bg-slate-100"></div>
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <div class="font-semibold text-slate-800">Laporan Mingguan</div>
                                            <div class="text-sm text-slate-500">Kirim laporan ke email setiap minggu</div>
                                        </div>
                                        <button class="settings-toggle" onclick="this.classList.toggle('on')"></button>
                                    </div>
                                    <div class="h-px bg-slate-100"></div>
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <div class="font-semibold text-slate-800">Notifikasi Leaderboard</div>
                                            <div class="text-sm text-slate-500">Beritahu saat peringkat kelasmu berubah</div>
                                        </div>
                                        <button class="settings-toggle on" onclick="this.classList.toggle('on')"></button>
                                    </div>
                                </div>
                                <div class="mt-6 flex justify-end">
                                    <button onclick="showToast('✅ Pengaturan notifikasi disimpan!')" class="btn-primary py-3 px-6 text-sm">
                                        <i class="fa-solid fa-floppy-disk"></i> Simpan Pengaturan
                                    </button>
                                </div>
                            </div>

                            <!-- Tema -->
                            <div id="settings-tema" class="card p-6 hidden">
                                <div class="flex items-center gap-3 mb-6">
                                    <i class="fa-solid fa-palette text-green-600 text-xl"></i>
                                    <h2 class="font-bold text-xl text-slate-800">Tema & Tampilan</h2>
                                </div>
                                <div class="mb-2 text-xs font-bold tracking-widest text-slate-400 uppercase">Pilih Tema Warna</div>
                                <div class="text-xs text-slate-400 mb-4">Perubahan warna diterapkan ke seluruh isi website. Loading screen tidak terpengaruh.</div>
                                <div class="grid grid-cols-3 sm:grid-cols-5 gap-3 mt-3" id="theme-swatches">
                                    <div class="theme-swatch selected" data-theme="eco" onclick="selectTheme(this,'eco')">
                                        <div class="rounded-2xl h-16 mb-2" style="background:linear-gradient(135deg,#064e3b,#10b981)"></div>
                                        <div class="text-xs font-semibold text-center text-slate-700">Eco Green</div>
                                    </div>
                                    <div class="theme-swatch" data-theme="ocean" onclick="selectTheme(this,'ocean')">
                                        <div class="rounded-2xl h-16 mb-2" style="background:linear-gradient(135deg,#1e3a5f,#0ea5e9)"></div>
                                        <div class="text-xs font-semibold text-center text-slate-700">Ocean Blue</div>
                                    </div>
                                    <div class="theme-swatch" data-theme="earth" onclick="selectTheme(this,'earth')">
                                        <div class="rounded-2xl h-16 mb-2" style="background:linear-gradient(135deg,#78350f,#f59e0b)"></div>
                                        <div class="text-xs font-semibold text-center text-slate-700">Earth Gold</div>
                                    </div>
                                    <div class="theme-swatch" data-theme="forest" onclick="selectTheme(this,'forest')">
                                        <div class="rounded-2xl h-16 mb-2" style="background:linear-gradient(135deg,#14532d,#4ade80)"></div>
                                        <div class="text-xs font-semibold text-center text-slate-700">Forest</div>
                                    </div>
                                    <div class="theme-swatch" data-theme="slate" onclick="selectTheme(this,'slate')">
                                        <div class="rounded-2xl h-16 mb-2" style="background:linear-gradient(135deg,#1e293b,#64748b)"></div>
                                        <div class="text-xs font-semibold text-center text-slate-700">Slate Dark</div>
                                    </div>
                                </div>
                                <style>
                                    .theme-swatch { cursor:pointer; padding:8px; border-radius:16px; border:2px solid transparent; transition:all .2s; }
                                    .theme-swatch.selected { border-color:var(--green-3); background:#f0fdf4; }
                                    .theme-swatch:hover { border-color:#d1fae5; }
                                
        /* ============= NEWS ARTICLE MODAL ============= */
        .news-modal-overlay {
            position: fixed; inset: 0;
            background: rgba(2,13,8,0.88);
            display: flex; align-items: center; justify-content: center;
            z-index: 9995; backdrop-filter: blur(12px);
            opacity: 0; animation: news-bg-in 0.4s ease forwards;
        }
        @keyframes news-bg-in { to { opacity: 1; } }
        .news-modal-box {
            background: #fff; border-radius: 28px;
            max-width: 680px; width: calc(100% - 32px);
            max-height: 90vh; overflow-y: auto;
            transform: scale(0.85) translateY(40px); opacity: 0;
            animation: news-box-in 0.5s cubic-bezier(0.34,1.4,0.64,1) 0.1s forwards;
            position: relative;
        }
        @keyframes news-box-in {
            to { transform: scale(1) translateY(0); opacity: 1; }
        }
        .news-modal-hero {
            width: 100%; height: 280px; object-fit: cover;
            border-radius: 24px 24px 0 0; display: block;
        }
        .news-modal-body { padding: 28px; }
        .news-modal-close {
            position: absolute; top: 16px; right: 16px; z-index: 10;
            width: 40px; height: 40px; border-radius: 50%;
            background: rgba(0,0,0,0.5); backdrop-filter: blur(8px);
            border: none; color: #fff; font-size: 18px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all .2s;
        }
        .news-modal-close:hover { background: rgba(0,0,0,0.75); transform: scale(1.1); }

        /* ============= ONBOARDING KUESIONER ============= */
        #onboarding-screen {
            position: fixed; inset: 0; z-index: 99998;
            background: linear-gradient(135deg, #022c1a 0%, #064e3b 50%, #065f46 100%);
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
        }
        .onboard-bg-orb {
            position: absolute; border-radius: 50%; pointer-events: none;
            filter: blur(80px);
        }
        .onboard-progress-dots {
            display: flex; gap: 10px; justify-content: center; margin-bottom: 36px;
        }
        .onboard-dot {
            width: 10px; height: 10px; border-radius: 50%;
            background: rgba(167,243,208,0.25);
            transition: all 0.4s cubic-bezier(0.34,1.4,0.64,1);
        }
        .onboard-dot.active {
            background: #34d399; width: 28px; border-radius: 999px;
        }
        .onboard-card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(52,211,153,0.2);
            border-radius: 28px; padding: 40px;
            max-width: 520px; width: calc(100% - 40px);
            position: relative; z-index: 2;
            text-align: center;
        }
        .onboard-question {
            transition: opacity 0.5s ease, transform 0.5s cubic-bezier(0.34,1.2,0.64,1);
        }
        .onboard-question.fade-out {
            opacity: 0; transform: translateX(-30px);
        }
        .onboard-question.fade-in {
            opacity: 1; transform: translateX(0);
        }
        .onboard-option {
            background: rgba(255,255,255,0.07);
            border: 1.5px solid rgba(52,211,153,0.2);
            border-radius: 16px; padding: 14px 20px;
            color: #a7f3d0; font-size: 14px; font-weight: 600;
            cursor: pointer; transition: all 0.25s; text-align: left;
            display: flex; align-items: center; gap: 12px;
            width: 100%; margin-bottom: 10px;
        }
        .onboard-option:hover, .onboard-option.selected {
            background: rgba(52,211,153,0.2);
            border-color: rgba(52,211,153,0.7);
            color: #fff; transform: translateX(4px);
        }
        .onboard-option .option-letter {
            width: 28px; height: 28px; border-radius: 50%;
            background: rgba(52,211,153,0.25);
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 800; flex-shrink: 0;
        }
        .onboard-btn {
            background: linear-gradient(135deg, #059669, #10b981);
            color: #fff; border: none; border-radius: 999px;
            padding: 14px 36px; font-weight: 800; font-size: 15px;
            cursor: pointer; margin-top: 20px; width: 100%;
            transition: all .3s cubic-bezier(0.34,1.4,0.64,1);
            box-shadow: 0 6px 24px rgba(16,185,129,0.4);
        }
        .onboard-btn:hover { transform: translateY(-3px) scale(1.03); box-shadow: 0 12px 32px rgba(16,185,129,0.5); }
        .onboard-skip {
            color: rgba(167,243,208,0.45); font-size: 13px;
            cursor: pointer; margin-top: 16px; display: block;
            transition: color .2s;
        }
        .onboard-skip:hover { color: rgba(167,243,208,0.75); }
        .onboard-referral-input {
            width: 100%; background: rgba(255,255,255,0.1);
            border: 1.5px solid rgba(52,211,153,0.3);
            border-radius: 16px; padding: 14px 20px;
            color: #fff; font-size: 15px; font-weight: 600;
            font-family: inherit; outline: none; letter-spacing: 3px;
            text-align: center; text-transform: uppercase;
            transition: border .25s;
        }
        .onboard-referral-input::placeholder { color: rgba(167,243,208,0.35); letter-spacing: 2px; text-transform: none; }
        .onboard-referral-input:focus { border-color: rgba(52,211,153,0.7); }

        /* login page moved to login.php */

        /* ============= REFERRAL CODE on Profile ============= */
        .referral-code-box {
            background: linear-gradient(135deg, #f0fdf4, #ecfdf5);
            border: 2px dashed #34d399;
            border-radius: 20px; padding: 20px;
            text-align: center; position: relative;
        }
        .referral-code-display {
            font-family: 'Space Grotesk', monospace;
            font-size: 2rem; font-weight: 800;
            color: #065f46; letter-spacing: 6px;
            display: block; margin: 10px 0;
        }
    </style>
                                <div class="mt-6 flex items-center justify-between gap-3 p-4 bg-slate-50 rounded-2xl">
                                    <div>
                                        <div class="text-sm font-bold text-slate-700" id="theme-preview-name">Eco Green</div>
                                        <div class="text-xs text-slate-400">Tema aktif saat ini</div>
                                    </div>
                                    <button onclick="applySelectedTheme()" class="btn-primary py-3 px-6 text-sm">
                                        <i class="fa-solid fa-wand-magic-sparkles"></i> Terapkan Tema
                                    </button>
                                </div>
                            </div>

                            <!-- Keamanan -->
                            <div id="settings-keamanan" class="card p-6 hidden">
                                <div class="flex items-center gap-3 mb-6">
                                    <i class="fa-solid fa-shield-halved text-green-600 text-xl"></i>
                                    <h2 class="font-bold text-xl text-slate-800">Keamanan</h2>
                                </div>
                                <h3 class="font-bold text-slate-700 mb-4">Ubah Password</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5 block">Password Lama</label>
                                        <input type="password" class="w-full border-2 border-slate-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 transition" placeholder="••••••••">
                                    </div>
                                    <div>
                                        <label class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5 block">Password Baru</label>
                                        <input type="password" class="w-full border-2 border-slate-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 transition" placeholder="••••••••">
                                    </div>
                                    <div>
                                        <label class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5 block">Konfirmasi Password Baru</label>
                                        <input type="password" class="w-full border-2 border-slate-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-green-400 transition" placeholder="••••••••">
                                    </div>
                                </div>
                                <div class="mt-6 pt-5 border-t border-slate-100">
                                    <h3 class="font-bold text-slate-700 mb-2">Manajemen Sesi</h3>
                                    <div class="text-sm text-slate-500 mb-3">Login terakhir: 23 Feb 2026 14:15</div>
                                    <button onclick="showToast('✅ Semua sesi lain telah dilogout!')" class="border-2 border-slate-200 rounded-2xl px-5 py-2.5 text-sm font-semibold hover:bg-slate-50 transition flex items-center gap-2">
                                        <i class="fa-solid fa-right-from-bracket text-slate-500"></i> Logout Semua Sesi Lain
                                    </button>
                                </div>
                                <div class="mt-5 flex justify-end">
                                    <button onclick="showToast('🔑 Password berhasil diubah!')" class="btn-primary py-3 px-6 text-sm">
                                        <i class="fa-solid fa-key"></i> Ubah Password
                                    </button>
                                </div>
                            </div>

                            <!-- Tentang -->
                            <div id="settings-tentang" class="card p-6 hidden">
                                <div class="flex items-center gap-3 mb-6">
                                    <i class="fa-solid fa-circle-info text-green-600 text-xl"></i>
                                    <h2 class="font-bold text-xl text-slate-800">Tentang Aplikasi</h2>
                                </div>
                                <div class="space-y-4 text-sm text-slate-600">
                                    <div class="flex items-center gap-4 bg-slate-50 rounded-2xl p-4">
                                        <div class="w-12 h-12 rounded-2xl eco-bg flex items-center justify-center text-2xl">🌿</div>
                                        <div>
                                            <div class="font-bold text-slate-800">My Carbon Tracker</div>
                                            <div class="text-xs text-slate-400">Versi 2.0.0 • Februari 2026</div>
                                        </div>
                                    </div>
                                    <div class="leading-relaxed">Aplikasi ini dikembangkan sebagai proyek P5 (Projek Penguatan Profil Pelajar Pancasila) oleh siswa SMK Negeri 3 Jember untuk meningkatkan kesadaran lingkungan dan mengurangi emisi karbon di lingkungan sekolah.</div>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="bg-green-50 rounded-2xl p-3 text-center">
                                            <div class="font-bold text-green-700 text-lg">12,450</div>
                                            <div class="text-xs text-slate-500">kg CO₂ Dihindari</div>
                                        </div>
                                        <div class="bg-green-50 rounded-2xl p-3 text-center">
                                            <div class="font-bold text-green-700 text-lg">847</div>
                                            <div class="text-xs text-slate-500">Pengguna Aktif</div>
                                        </div>
                                    </div>
                                    <div class="text-xs text-slate-400">© 2026 SMK Negeri 3 Jember • Dibuat dengan 💚 untuk bumi yang lebih baik</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>
</div><!-- end app-wrapper -->

<!-- TOAST -->
<div id="toast">
    <span id="toast-icon">✅</span>
    <span id="toast-text">Berhasil!</span>
</div>

<!-- NOTIF DROPDOWN -->
<div id="notif-dropdown" class="hidden fixed top-16 right-6 z-50 w-80 bg-white border border-slate-100 rounded-3xl shadow-2xl overflow-hidden">
    <div class="p-4 border-b bg-slate-50">
        <div class="flex items-center justify-between">
            <span class="font-bold text-slate-800">Notifikasi</span>
            <button onclick="markAllRead()" class="text-xs text-green-600 font-semibold">Tandai Semua Dibaca</button>
        </div>
    </div>
    <div class="divide-y" id="notif-list"></div>
</div>

<script>
// ====================== DATA ======================
const activities = [
    { icon:'🛵', label:'Naik motor 12 km', time:'Hari ini • 18:20', emisi:'-4.2 kg', color:'text-green-600' },
    { icon:'💡', label:'Lampu menyala 4 jam', time:'Kemarin • 20:15', emisi:'-1.8 kg', color:'text-green-600' },
    { icon:'🍲', label:'Makan nasi + sayur', time:'Hari ini • 12:30', emisi:'-0.9 kg', color:'text-green-600' },
    { icon:'🚗', label:'Mobil ke sekolah 8 km', time:'Kemarin • 07:00', emisi:'-6.5 kg', color:'text-red-500' },
    { icon:'🛍️', label:'Belanja pakai 3 kantong plastik', time:'3 hari lalu • 15:00', emisi:'-0.06 kg', color:'text-green-600' },
];

const lbData = [
    { rank:1, kelas:'XII TKJ 1', siswa:32, total:89, delta:-12, color:'text-green-600' },
    { rank:2, kelas:'X RPL 2', siswa:30, total:128, delta:-8, color:'text-green-600', me:true },
    { rank:3, kelas:'XI DPIB 3', siswa:28, total:145, delta:5, color:'text-red-500' },
    { rank:4, kelas:'X TKJ 4', siswa:34, total:172, delta:-3, color:'text-green-600' },
    { rank:5, kelas:'XI AKL 1', siswa:31, total:189, delta:2, color:'text-red-500' },
    { rank:6, kelas:'XII MM 2', siswa:29, total:205, delta:-1, color:'text-green-600' },
];

const notifications = [
    { icon:'🏆', title:'Kelas kamu naik ke peringkat #2!', time:'5 menit lalu', read:false },
    { icon:'🔥', title:'Streak 7 hari tercapai! Luar biasa!', time:'1 jam lalu', read:false },
    { icon:'💡', title:'Tips: Matikan AC saat keluar ruangan', time:'2 jam lalu', read:false },
    { icon:'📊', title:'Laporan mingguan sudah tersedia', time:'1 hari lalu', read:true },
];

const eduModules = [
    { icon:'🌡️', title:'Apa itu Emisi Karbon?', desc:'Pelajari tentang gas rumah kaca dan dampaknya terhadap iklim global.', status:'done', content:'Emisi karbon adalah pelepasan gas CO₂ dan gas rumah kaca lainnya ke atmosfer. Gas ini menyebabkan efek rumah kaca yang meningkatkan suhu bumi. Aktivitas manusia seperti membakar bahan bakar fosil, deforestasi, dan industri adalah penyebab utama. Setiap 1°C kenaikan suhu bumi berdampak signifikan pada ekosistem, seperti mencairnya es kutub dan naiknya permukaan laut.' },
    { icon:'🚗', title:'Jejak Karbon Transportasi', desc:'Bagaimana pilihanmu bepergian mempengaruhi emisi harian?', status:'done', content:'Transportasi menyumbang ~29% emisi karbon global. Motor bensin menghasilkan 0.21 kg CO₂ per km, mobil bensin 0.41 kg/km. Solusinya: gunakan transportasi publik (hemat 70% emisi), bersepeda (0 emisi), atau kendaraan listrik. Bayangkan jika setiap siswa beralih dari motor ke sepeda 2 hari/minggu — bisa hemat 50 kg CO₂ per bulan per orang!' },
    { icon:'⚡', title:'Energi Hemat di Rumah', desc:'Cara mengurangi konsumsi listrik dan dampaknya.', status:'ongoing', content:'Sektor rumah tangga menyumbang ~20% emisi. Cara hemat: matikan lampu bila tidak dipakai, set AC di 25-26°C (hemat 10% per derajat), cabut charger bila tidak digunakan (vampire power!), dan gunakan peralatan berlabel energi efisien. Beralih ke panel surya bisa mengurangi emisi listrik hingga 93%.' },
    { icon:'🥩', title:'Emisi dari Makanan', desc:'Mengapa pilihan menu makanmu memengaruhi iklim?', status:'locked', content:'Produksi makanan menyumbang ~26% emisi global. Daging sapi paling "boros" emisi: 27 kg CO₂ per 1 kg daging! Sebaliknya, sayuran dan kacang-kacangan hanya 0.4–2 kg CO₂/kg. Mengurangi konsumsi daging merah 1x/minggu bisa hemat hingga 160 kg CO₂/tahun. "Senin tanpa daging" adalah langkah mudah yang berdampak besar.' },
    { icon:'♻️', title:'Pengelolaan Sampah Hijau', desc:'Dari daur ulang hingga zero waste lifestyle.', status:'locked', content:'Sampah organik di TPA menghasilkan metana — gas rumah kaca 80x lebih kuat dari CO₂. Solusi: komposter rumah, pilah sampah (organik, plastik, kertas), bawa tas belanja sendiri, dan hindari produk sekali pakai. Sekolahmu bisa membuat bank sampah untuk mengolah sampah jadi nilai ekonomi sekaligus mengurangi emisi!' },
];

const quizQuestions = [
    { q:'Berapa kg CO₂ yang dihasilkan 1 liter bahan bakar bensin?', options:['1.2 kg','2.3 kg','3.4 kg','0.8 kg'], answer:1 },
    { q:'Aktivitas manakah yang PALING banyak menghasilkan emisi?', options:['Bersepeda','Makan daging sapi','Mematikan lampu','Minum air putih'], answer:1 },
    { q:'Panel surya dapat mengurangi emisi listrik hingga berapa persen?', options:['30%','50%','70%','93%'], answer:3 },
    { q:'Apa kepanjangan dari P5 dalam Kurikulum Merdeka?', options:['Projek Penguatan Profil Pelajar Pancasila','Program Pemberdayaan Pelajar Produktif','Penguatan Pendidikan Praktis Populer','Projek Prestasi Pelajar Pintar'], answer:0 },
];

// ====================== STATE ======================
let currentPage = 0;
let quizIdx = 0, quizScore = 0, quizActive = false;
let calcTrans = 0, calcEnergy = 0, calcFood = 0;

// ====================== INIT ======================
window.addEventListener('DOMContentLoaded', () => {
    // Carbon.php: Hanya bisa diakses setelah login dari login.php
    // Jika belum login, redirect ke login.php
    const loggedInUser = sessionStorage.getItem('loggedInUser');
    const loginTime = sessionStorage.getItem('loginTime');
    
    // Cek session valid (max 8 jam)
    const sessionValid = loggedInUser && loginTime && (Date.now() - parseInt(loginTime)) < 8 * 60 * 60 * 1000;
    
    if (!sessionValid) {
        // Redirect ke login.php
        // Uncomment baris ini di production PHP:
        // window.location.href = 'login.php';
        // Untuk demo: jalankan alur onboarding langsung
        showOnboardingFromStart();
        return;
    }
    
    // Sudah login: tampilkan loading langsung (skip login & onboarding)
    const ls = document.getElementById('loading-screen');
    if (ls) { ls.style.display = 'flex'; startLoader(); }
});

function showOnboardingFromStart() {
    // Jika belum login di sessionStorage, mulai dari onboarding (demo mode)
    // Di production, ini seharusnya redirect ke login.php
    const ob = document.getElementById('onboarding-screen');
    if (ob) {
        ob.style.display = 'flex';
    }
}

function initAppAfterLogin() {
    renderBarChart('minggu');
    renderActivities();
    renderLbTable();
    renderNotifs();
    renderEduModules();
    renderHistoryList();
    startClock();
    switchPage(0);
    // Carousel
    renderCarousel();
    startCarouselAuto();
    // Tips widget
    showTip(0, 1);
    startTipTimer();
    // Spline/Lottie
    injectSplineViewers();
    // Enhance leaderboard
    setTimeout(enhanceLeaderboard, 500);
}

// ====================== NAVIGATION ======================
function switchPage(page) {
    document.querySelectorAll('[id^="page-"]').forEach(p => p.classList.add('hidden'));
    document.querySelectorAll('[id^="nav-"]').forEach(n => {
        n.classList.remove('nav-active');
        n.style.color = '';
    });
    document.getElementById(`page-${page}`).classList.remove('hidden');
    document.getElementById(`nav-${page}`).classList.add('nav-active');
    currentPage = page;

    const titles = ['Dashboard','Kalkulator Emisi','Leaderboard Kelas','Sertifikat & Pencapaian','Edukasi','Profil Saya','Pengaturan'];
    document.getElementById('header-title').textContent = page === 0 ? 'Halo, Avniela! 🌱' : titles[page];
    closeSidebar();
}

function toggleSidebar() {
    const s = document.getElementById('sidebar');
    const o = document.getElementById('overlay');
    s.classList.toggle('open');
    o.classList.toggle('show');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('overlay').classList.remove('show');
}

// ====================== CLOCK ======================
function startClock() {
    function tick() {
        const now = new Date();
        const h = String(now.getHours()).padStart(2,'0');
        const m = String(now.getMinutes()).padStart(2,'0');
        const s = String(now.getSeconds()).padStart(2,'0');
        document.getElementById('live-time').textContent = `${h}:${m}:${s}`;
    }
    tick(); setInterval(tick, 1000);
}

// ====================== BAR CHART ======================
const chartWeek = { labels:['Sen','Sel','Rab','Kam','Jum','Sab','Min'], values:[4.2,6.1,3.8,7.2,2.5,5.9,4.1] };
const chartMonth = { labels:['M1','M2','M3','M4'], values:[22,28,18,32] };

function renderBarChart(period) {
    const data = period === 'minggu' ? chartWeek : chartMonth;
    const max = Math.max(...data.values);
    const chart = document.getElementById('bar-chart');
    const labels = document.getElementById('bar-labels');

    chart.innerHTML = data.values.map((v,i) => `
        <div class="flex-1 flex flex-col items-center gap-1 group">
            <div class="text-xs font-bold text-slate-500 opacity-0 group-hover:opacity-100 transition">${v} kg</div>
            <div class="w-full chart-bar rounded-t-xl ${v === max ? 'bg-red-400' : 'bg-gradient-to-t from-green-500 to-green-400'}"
                style="height:${(v/max*100)}%; min-height:8px"></div>
        </div>`).join('');
    labels.innerHTML = data.labels.map(l => `<span>${l}</span>`).join('');
}

function chartPeriod(btn, period) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('tab-active'));
    btn.classList.add('tab-active');
    renderBarChart(period);
}

// ====================== ACTIVITIES ======================
function renderActivities() {
    const list = document.getElementById('activity-list');
    list.innerHTML = activities.map(a => `
        <div class="card p-4 flex items-center gap-4">
            <div class="text-3xl">${a.icon}</div>
            <div class="flex-1 min-w-0">
                <div class="font-semibold text-sm truncate">${a.label}</div>
                <div class="text-xs text-slate-400">${a.time}</div>
            </div>
            <div class="text-sm font-bold ${a.color}">${a.emisi}</div>
        </div>`).join('');
}

// ====================== LEADERBOARD ======================
function renderLbTable() {
    const tbody = document.getElementById('lb-table');
    tbody.innerHTML = lbData.map(r => `
        <tr class="lb-row ${r.me ? 'lb-my-row' : ''}">
            <td class="p-4 font-black text-lg">${r.rank <= 3 ? ['🥇','🥈','🥉'][r.rank-1] : `#${r.rank}`}</td>
            <td class="p-4 font-semibold">${r.kelas}${r.me ? ' <span class="badge badge-green ml-1">Kamu</span>' : ''}</td>
            <td class="p-4 text-slate-500 hidden sm:table-cell">${r.siswa} siswa</td>
            <td class="p-4 font-bold">${r.total} kg</td>
            <td class="p-4 hidden md:table-cell">
                <div class="w-32 progress-bar"><div class="progress-fill ${r.total < 130 ? 'bg-green-400':'bg-red-300'}" style="width:${Math.min(r.total/250*100,100)}%"></div></div>
            </td>
            <td class="p-4 font-semibold ${r.color}">${r.delta > 0 ? '↑' : '↓'} ${Math.abs(r.delta)}%</td>
        </tr>`).join('');
}

function lbFilter(btn, period) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('tab-active'));
    btn.classList.add('tab-active');
    showToast(`📊 Menampilkan data: ${period === 'minggu' ? 'Minggu Ini' : period === 'bulan' ? 'Bulan Ini' : 'All Time'}`);
}

// ====================== NOTIFICATIONS ======================
function renderNotifs() {
    document.getElementById('notif-list').innerHTML = notifications.map(n => `
        <div class="p-4 flex gap-3 items-start hover:bg-slate-50 transition ${n.read ? 'opacity-60' : ''}">
            <div class="text-2xl">${n.icon}</div>
            <div class="flex-1">
                <div class="text-sm font-semibold">${n.title}</div>
                <div class="text-xs text-slate-400 mt-0.5">${n.time}</div>
            </div>
            ${!n.read ? '<div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>' : ''}
        </div>`).join('');
}

function showNotifDropdown() {
    const d = document.getElementById('notif-dropdown');
    d.classList.toggle('hidden');
    document.addEventListener('click', function handler(e) {
        if (!d.contains(e.target) && !e.target.closest('[onclick="showNotifDropdown()"]')) {
            d.classList.add('hidden');
            document.removeEventListener('click', handler);
        }
    });
}

function markAllRead() {
    notifications.forEach(n => n.read = true);
    renderNotifs();
    document.getElementById('notif-badge').classList.add('hidden');
    showToast('✅ Semua notifikasi ditandai dibaca');
}

// ====================== KALKULATOR ======================
function syncRange(rangeId, numberId) {
    const num = document.getElementById(numberId);
    const range = document.getElementById(rangeId);
    range.value = Math.min(num.value, range.max);
}

function updateCalc() {
    // TRANSPORTASI
    const km = parseFloat(document.getElementById('n-km')?.value || document.getElementById('s-km')?.value || 0);
    document.getElementById('n-km').value = document.getElementById('s-km').value;
    const vehicleFactor = parseFloat(document.getElementById('vehicle-type').value);
    const ojek = parseFloat(document.getElementById('n-ojek')?.value || 0);
    calcTrans = km * vehicleFactor + ojek * 0.25;

    // ENERGI
    const ac = parseFloat(document.getElementById('s-ac').value);
    const lamp = parseFloat(document.getElementById('s-lamp').value);
    const tv = parseFloat(document.getElementById('s-tv').value);
    const pf = parseFloat(document.getElementById('power-source').value);
    document.getElementById('n-ac').value = ac;
    document.getElementById('n-lamp').value = lamp;
    document.getElementById('n-tv').value = tv;
    calcEnergy = (ac * 0.8 + lamp * 0.05 + tv * 0.1) * pf;

    // MAKANAN
    const beef = parseFloat(document.getElementById('s-beef').value);
    const chicken = parseFloat(document.getElementById('s-chicken').value);
    const plastic = parseFloat(document.getElementById('s-plastic').value);
    const veg = parseFloat(document.getElementById('s-veg').value);
    document.getElementById('n-beef').value = beef;
    document.getElementById('n-chicken').value = chicken;
    document.getElementById('n-plastic').value = plastic;
    document.getElementById('n-veg').value = veg;
    calcFood = beef * 2.5 + chicken * 0.7 + plastic * 0.02 - veg * 0.1;
    calcFood = Math.max(0, calcFood);

    // Update section results
    document.getElementById('trans-result').textContent = calcTrans.toFixed(2) + ' kg';
    document.getElementById('energy-result').textContent = calcEnergy.toFixed(2) + ' kg';
    document.getElementById('food-result').textContent = calcFood.toFixed(2) + ' kg';

    const grand = calcTrans + calcEnergy + calcFood;
    document.getElementById('grand-total').textContent = grand.toFixed(1);

    // Progress bar (max 50kg)
    const pct = Math.min(grand / 50 * 100, 100);
    const bar = document.getElementById('grand-bar');
    bar.style.width = pct + '%';
    bar.className = 'progress-fill ' + (grand < 20 ? 'bg-green-500' : grand < 35 ? 'bg-amber-400' : 'bg-red-500');

    // Status text
    let status, tips = '';
    if (grand === 0) { status = 'Mulai isi data di bawah ini'; }
    else if (grand < 20) { status = '🟢 Hebat! Emisimu hari ini tergolong rendah'; tips = 'Kamu sudah melakukan yang terbaik! Pertahankan kebiasaan ramah lingkunganmu.'; }
    else if (grand < 35) { status = '🟡 Cukup — ada ruang untuk perbaikan'; tips = 'Coba kurangi penggunaan AC atau pilih moda transportasi lebih ramah lingkungan besok.'; }
    else { status = '🔴 Tinggi — yuk kurangi emisimu!'; tips = 'Emisimu di atas rata-rata. Coba beralih ke sepeda, matikan AC lebih awal, atau kurangi daging merah.'; }

    document.getElementById('total-status').textContent = status;

    const tipsBox = document.getElementById('eco-tips');
    if (grand > 0 && tips) {
        document.getElementById('tips-text').textContent = tips;
        tipsBox.classList.remove('hidden');
    } else {
        tipsBox.classList.add('hidden');
    }
}

function resetKalkulator() {
    ['s-km','s-ac','s-lamp','s-tv','s-beef','s-chicken','s-plastic','s-veg','s-ojek'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = 0;
    });
    ['n-km','n-ac','n-lamp','n-tv','n-beef','n-chicken','n-plastic','n-veg','n-ojek'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = 0;
    });
    calcTrans = calcEnergy = calcFood = 0;
    document.getElementById('grand-total').textContent = '0.0';
    document.getElementById('grand-bar').style.width = '0%';
    document.getElementById('total-status').textContent = 'Mulai isi data di bawah ini';
    document.getElementById('eco-tips').classList.add('hidden');
    ['trans-result','energy-result','food-result'].forEach(id => document.getElementById(id).textContent = '0.0 kg');
    showToast('🔄 Kalkulator direset');
}

// ===== GLOBAL STATE for syncing =====
let savedEmisiData = {
    total: 0, trans: 0, energy: 0, food: 0,
    history: [], streak: 7, savedCount: 0
};

function saveData() {
    const grand = calcTrans + calcEnergy + calcFood;
    if (grand === 0) {
        showToast('⚠️ Isi minimal satu data terlebih dahulu!','#f59e0b');
        return;
    }
    // Save to global state
    savedEmisiData.total = grand;
    savedEmisiData.trans = calcTrans;
    savedEmisiData.energy = calcEnergy;
    savedEmisiData.food = calcFood;
    savedEmisiData.savedCount++;
    savedEmisiData.history.unshift({ date: new Date().toLocaleDateString('id-ID'), total: grand, trans: calcTrans, energy: calcEnergy, food: calcFood });

    // Sync Dashboard stats
    syncDashboard(grand);
    // Sync Certificate progress
    syncCertificates(grand);

    showModal('saveModal');
}

function syncDashboard(emisi) {
    // Update hero text
    const heroEl = document.querySelector('#page-0 .eco-bg h2');
    if (heroEl) {
        const saved = Math.max(0, (42 - emisi).toFixed(1));
        if (emisi < 20) {
            heroEl.innerHTML = `Kamu sudah hemat <span class="text-amber-300">${saved} kg CO₂</span> hari ini! 🎉`;
        } else {
            heroEl.innerHTML = `Emisi hari ini: <span class="text-amber-300">${emisi.toFixed(1)} kg CO₂</span> — mari kurangi!`;
        }
    }
    // Update stat cards
    const totalCard = document.querySelector('#page-0 .text-3xl.font-black.text-slate-800');
    if (totalCard) { totalCard.innerHTML = emisi.toFixed(0) + '<span class="text-base text-slate-400 ml-1">kg</span>'; }

    // Update donut center
    const donutCenter = document.querySelector('#page-0 .text-4xl.font-black');
    if (donutCenter) donutCenter.textContent = emisi.toFixed(0);

    // Add to activity list
    const activityList = document.getElementById('activity-list');
    if (activityList && emisi > 0) {
        const newItem = document.createElement('div');
        newItem.className = 'card p-4 flex items-center gap-4';
        newItem.style.borderLeft = '3px solid #10b981';
        newItem.innerHTML = `
            <div class="text-3xl">📊</div>
            <div class="flex-1 min-w-0">
                <div class="font-semibold text-sm truncate">Data baru disimpan</div>
                <div class="text-xs text-slate-400">Baru saja • Transportasi + Energi + Makanan</div>
            </div>
            <div class="text-sm font-bold text-green-600">${emisi.toFixed(1)} kg</div>`;
        activityList.prepend(newItem);
    }
    showToast('📊 Dashboard diperbarui!');
}

function syncCertificates(emisi) {
    // Calculate cumulative
    const cumulative = savedEmisiData.history.reduce((sum, h) => sum + h.total, 0);

    // Check "Pahlawan Karbon" (>100 kg saved)
    const savedTotal = Math.max(0, 128 - cumulative);
    if (cumulative > 100) {
        showToast('🏅 Badge "Pahlawan Karbon" terbuka!', '#059669');
    }

    // Update badge progress bars on cert page
    const certBars = document.querySelectorAll('#page-3 .progress-fill');
    certBars.forEach((bar, i) => {
        // Auto-update based on actual data
        if (i === 0) { // Energy Saver
            const energyDays = savedEmisiData.savedCount;
            const pct = Math.min(energyDays / 14 * 100, 100);
            bar.style.width = pct + '%';
            const label = bar.closest('.bg-slate-100')?.querySelector('.text-xs');
            if (label) label.textContent = `Progress: ${energyDays}/14 hari`;
        }
    });

    // Update streak
    savedEmisiData.streak = Math.min(savedEmisiData.savedCount + 7, 30);
    const streakCard = document.querySelector('#page-0 .text-3xl.font-black.text-purple-600');
    if (streakCard) streakCard.innerHTML = savedEmisiData.streak + '<span class="text-base ml-1 text-slate-400">hari</span>';

    // Update profile stats
    const profileStats = document.querySelectorAll('#page-5 .stat-box .text-2xl.font-black');
    if (profileStats[0]) profileStats[0].textContent = emisi.toFixed(0);
    if (profileStats[1]) profileStats[1].textContent = savedEmisiData.streak;
}

// ====================== EDUKASI ======================
function renderEduModules() {
    const container = document.getElementById('edu-modules');
    // FIXED: Recalculate lock status — a module is unlocked only if all PREVIOUS modules are 'done'
    // This fixes the sequential unlock bug
    let allPrevDone = true;
    for (let i = 0; i < eduModules.length; i++) {
        const m = eduModules[i];
        const originalStatus = m.status;
        if (i === 0) {
            // First module always unlocked
            if (m.status === 'locked') m.status = 'ongoing';
        } else {
            // Only unlock if all previous modules are done
            const prevDone = eduModules.slice(0, i).every(prev => prev.status === 'done');
            if (m.status === 'locked' && prevDone) {
                m.status = 'ongoing'; // Auto-unlock
            } else if (m.status !== 'done' && m.status !== 'ongoing' && !prevDone) {
                m.status = 'locked'; // Re-lock if prev not done
            }
        }
    }

    container.innerHTML = eduModules.map((m, i) => {
        const isUnlocked = m.status !== 'locked';
        const statusBadge = m.status === 'done' ? '<span class="badge badge-green">Selesai ✓</span>'
            : m.status === 'ongoing' ? '<span class="badge badge-amber">Sedang Belajar</span>'
            : '<span class="badge" style="background:#f1f5f9;color:#64748b;">🔒 Terkunci</span>';

        return `<div class="card overflow-hidden" style="cursor:default;transition:all 0.3s;${!isUnlocked ? 'opacity:0.55;' : ''}">
            <div class="p-5 flex items-center gap-4">
                <div class="text-4xl" style="${!isUnlocked ? 'filter:grayscale(1)' : ''}">${m.icon}</div>
                <div class="flex-1">
                    <div class="font-bold text-slate-800">${m.title}</div>
                    <div class="text-sm text-slate-500">${m.desc}</div>
                    ${!isUnlocked ? '<div class="text-xs text-slate-400 mt-1">⬆️ Selesaikan modul sebelumnya untuk membuka</div>' : ''}
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">${statusBadge}</div>
            </div>
            <div class="px-5 pb-5 flex gap-2">
                <button onclick="openEduPopup(${i})" class="btn-primary text-xs py-2 px-4" ${!isUnlocked ? 'style="opacity:0.5;cursor:not-allowed;"' : ''}>
                    <i class="fa-solid fa-book-open"></i> Pelajari Selengkapnya
                </button>
                ${isUnlocked ? `<button onclick="downloadModule(${i})" class="btn-outline text-xs py-2 px-3">
                    <i class="fa-solid fa-download"></i>
                </button>` : ''}
                ${m.status === 'ongoing' ? `<button onclick="markModuleDone(${i})" class="btn-outline text-xs py-2 px-3" style="border-color:#10b981;color:#059669;">
                    <i class="fa-solid fa-check"></i> Tandai Selesai
                </button>` : ''}
            </div>
        </div>`;
    }).join('');

    // Update progress bar
    const doneCount = eduModules.filter(m => m.status === 'done').length;
    const progFill = document.querySelector('#page-4 .progress-fill');
    if (progFill) progFill.style.width = (doneCount / eduModules.length * 100) + '%';
    const progLabel = document.querySelector('#page-4 .font-bold.text-green-600');
    if (progLabel) progLabel.textContent = doneCount + '/' + eduModules.length + ' Modul';
}

function markModuleDone(i) {
    eduModules[i].status = 'done';
    // Immediately unlock next module
    if (i + 1 < eduModules.length && eduModules[i+1].status === 'locked') {
        eduModules[i+1].status = 'ongoing';
        setTimeout(() => showToast('🔓 Modul "' + eduModules[i+1].title + '" terbuka!', '#059669'), 800);
    }
    renderEduModules();
    showToast('✅ Modul ' + (i+1) + ' selesai! Progress diperbarui.');
}

// ====================== QUIZ ======================
function startQuiz() {
    quizIdx = 0; quizScore = 0; quizActive = true;
    renderQuiz();
    document.getElementById('quiz-area').classList.remove('hidden');
}

function renderQuiz() {
    const qa = document.getElementById('quiz-area');
    if (quizIdx >= quizQuestions.length) {
        const pct = Math.round(quizScore / quizQuestions.length * 100);
        qa.innerHTML = `
            <div class="text-center py-4">
                <div class="text-5xl mb-3">${pct >= 75 ? '🎉' : '📚'}</div>
                <div class="font-bold text-xl text-slate-800">Hasil Kuis: ${quizScore}/${quizQuestions.length}</div>
                <div class="text-slate-500 text-sm mt-1">${pct >= 75 ? 'Luar biasa! Pengetahuanmu bagus!' : 'Terus belajar dan coba lagi!'}</div>
                <div class="mt-3 text-3xl font-black text-green-600">${pct}%</div>
                <button onclick="startQuiz()" class="btn-primary mt-4">Ulangi Kuis</button>
            </div>`;
        return;
    }
    const q = quizQuestions[quizIdx];
    qa.innerHTML = `
        <div>
            <div class="text-xs text-slate-400 mb-2">Pertanyaan ${quizIdx+1}/${quizQuestions.length}</div>
            <div class="font-bold text-slate-800 mb-4">${q.q}</div>
            <div class="space-y-2">
                ${q.options.map((o,i) => `
                    <button onclick="answerQuiz(${i})" class="w-full text-left border-2 border-slate-200 rounded-2xl px-4 py-3 text-sm font-medium hover:border-green-400 hover:bg-green-50 transition">
                        ${['A','B','C','D'][i]}. ${o}
                    </button>`).join('')}
            </div>
        </div>`;
}

function answerQuiz(picked) {
    const q = quizQuestions[quizIdx];
    const isRight = picked === q.answer;
    if (isRight) { quizScore++; showToast('✅ Jawaban benar! +1 poin'); }
    else { showToast(`❌ Kurang tepat. Jawaban: ${['A','B','C','D'][q.answer]}. ${q.options[q.answer]}`, '#ef4444'); }
    quizIdx++;
    setTimeout(renderQuiz, 1200);
}

// ====================== PROFIL ======================
function renderHistoryList() {
    const days = ['Min','Sab','Jum','Kam','Rab','Sel','Sen'];
    const vals = [8.2, 12.5, 5.1, 15.3, 9.8, 6.2, 11.4];
    document.getElementById('history-list').innerHTML = vals.map((v,i) => `
        <div class="flex items-center gap-3 py-2">
            <div class="text-xs text-slate-400 w-8 text-right">${days[i]}</div>
            <div class="flex-1 progress-bar h-3 bg-slate-100">
                <div class="h-full rounded-full ${v < 10 ? 'bg-green-400' : v < 15 ? 'bg-amber-400' : 'bg-red-400'}" style="width:${v/20*100}%"></div>
            </div>
            <div class="text-sm font-bold w-16 text-right ${v < 10 ? 'text-green-600' : v < 15 ? 'text-amber-600' : 'text-red-600'}">${v} kg</div>
        </div>`).join('');
}

function saveProfile() { showToast('✅ Profil berhasil disimpan!'); }

// ====================== SERTIFIKAT ======================
function downloadCert(name) {
    showToast(`📄 Sertifikat "${name}" sedang disiapkan…`);
    setTimeout(() => showToast(`✅ Sertifikat "${name}" siap didownload!`), 1500);
}
function shareAchievement(name) {
    showShareModal(`🎖️ ${name} — Aku berhasil meraih badge ini di My Carbon Tracker SMK 3 Jember!`);
}

// ====================== SHARE MODAL ======================
function showShareModal(text) {
    const msg = text || `🌍 Aku sudah hemat 128 kg CO₂ bulan ini di My Carbon Tracker!\nGabung bareng di SMK 3 Jember dan jadi Pahlawan Karbon! 🌱 #GayaHidupHijau #P5 #SMK3Jember`;
    document.body.insertAdjacentHTML('beforeend', `
        <div class="modal-overlay" id="share-modal">
            <div class="modal-box">
                <div class="p-8 text-center">
                    <div class="w-20 h-20 eco-bg rounded-3xl flex items-center justify-center text-5xl mx-auto shadow-lg">🌍</div>
                    <div class="text-xl font-bold mt-4 text-slate-800">Bagikan Pencapaianmu!</div>
                    <div class="mt-3 bg-slate-50 rounded-2xl p-4 text-sm text-left text-slate-600 font-mono leading-relaxed">${msg}</div>
                </div>
                <div class="p-5 border-t flex gap-3">
                    <button onclick="fakeShare('Instagram Story')" class="flex-1 py-3 rounded-2xl font-bold text-white text-sm" style="background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888)">
                        <i class="fa-brands fa-instagram mr-1"></i> IG Story
                    </button>
                    <button onclick="fakeShare('WhatsApp')" class="flex-1 py-3 rounded-2xl font-bold text-white text-sm bg-green-500">
                        <i class="fa-brands fa-whatsapp mr-1"></i> WhatsApp
                    </button>
                    <button onclick="fakeShare('Twitter/X')" class="flex-1 py-3 rounded-2xl font-bold text-white text-sm bg-slate-800">
                        <i class="fa-brands fa-x-twitter mr-1"></i> Twitter
                    </button>
                </div>
                <button onclick="document.getElementById('share-modal').remove()" class="w-full py-3 text-slate-400 text-sm hover:text-slate-600 transition">Tutup</button>
            </div>
        </div>`);
}

function fakeShare(platform) {
    document.getElementById('share-modal')?.remove();
    showToast(`📱 Dibagikan ke ${platform}! Keren!`);
}

// ====================== SAVE MODAL ======================
function showModal(type) {
    const grand = (calcTrans + calcEnergy + calcFood).toFixed(1);
    document.body.insertAdjacentHTML('beforeend', `
        <div class="modal-overlay" id="save-modal">
            <div class="modal-box">
                <div class="p-8 text-center">
                    <div class="text-6xl mb-4">${parseFloat(grand) < 20 ? '🎉' : parseFloat(grand) < 35 ? '😐' : '😟'}</div>
                    <div class="text-xl font-bold text-slate-800">Data Tersimpan!</div>
                    <div class="text-slate-500 text-sm mt-1">Emisi kamu hari ini:</div>
                    <div class="text-5xl font-black text-green-700 my-3">${grand}<span class="text-2xl"> kg CO₂</span></div>
                    <div class="grid grid-cols-3 gap-3 mt-4 text-sm">
                        <div class="bg-slate-50 rounded-2xl p-3">
                            <div class="text-lg">🚗</div>
                            <div class="font-bold">${calcTrans.toFixed(1)} kg</div>
                            <div class="text-xs text-slate-400">Transport</div>
                        </div>
                        <div class="bg-slate-50 rounded-2xl p-3">
                            <div class="text-lg">⚡</div>
                            <div class="font-bold">${calcEnergy.toFixed(1)} kg</div>
                            <div class="text-xs text-slate-400">Energi</div>
                        </div>
                        <div class="bg-slate-50 rounded-2xl p-3">
                            <div class="text-lg">🍽️</div>
                            <div class="font-bold">${calcFood.toFixed(1)} kg</div>
                            <div class="text-xs text-slate-400">Makanan</div>
                        </div>
                    </div>
                </div>
                <div class="p-5 border-t flex gap-3">
                    <button onclick="document.getElementById('save-modal').remove();switchPage(0)" class="flex-1 btn-primary py-3 justify-center">
                        <i class="fa-solid fa-house"></i> Dashboard
                    </button>
                    <button onclick="document.getElementById('save-modal').remove();showShareModal()" class="flex-1 btn-outline py-3 justify-center">
                        <i class="fa-solid fa-share-nodes"></i> Bagikan
                    </button>
                </div>
            </div>
        </div>`);
}

// ====================== TOAST ======================
function showToast(msg, bg) {
    const t = document.getElementById('toast');
    t.style.background = bg || '#1e293b';
    document.getElementById('toast-text').textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 3000);
}

// ====================== LOADING SCREEN ======================
function startLoader() {
    // Generate floating particles
    const pc = document.getElementById('load-particles');
    for (let i = 0; i < 24; i++) {
        const p = document.createElement('div');
        p.className = 'load-particle';
        const size = Math.random() * 6 + 2;
        p.style.cssText = `
            width:${size}px; height:${size}px;
            left:${Math.random()*100}%;
            animation-duration:${Math.random()*10+8}s;
            animation-delay:${Math.random()*8}s;
        `;
        pc.appendChild(p);
    }

    const statusMsgs = [
        'Memuat data emisi karbon...',
        'Menghitung jejak karbonmu...',
        'Mempersiapkan leaderboard...',
        'Mengaktifkan visualisasi...',
        'Hampir selesai...',
        'Selamat datang, Pahlawan! 🌿'
    ];
    let msgIdx = 0;
    const statusEl = document.getElementById('load-status');
    const msgTimer = setInterval(() => {
        msgIdx++;
        if (statusEl && msgIdx < statusMsgs.length) {
            statusEl.style.opacity = '0';
            statusEl.style.transition = 'opacity 0.25s ease';
            setTimeout(() => {
                statusEl.textContent = statusMsgs[msgIdx];
                statusEl.style.opacity = '1';
            }, 260);
        }
    }, 480);

    setTimeout(() => {
        clearInterval(msgTimer);
        const ls = document.getElementById('loading-screen');
        const app = document.getElementById('app-wrapper');
        ls.classList.add('fade-out');
        setTimeout(() => {
            ls.remove();
            app.style.display = 'flex';
            app.classList.add('revealed');
            // Initialize all app data
            initAppAfterLogin();
        }, 1200);
    }, 3000);
}

// ====================== NEWS CAROUSEL ======================
const carouselNews = [
    {
        img: 'https://picsum.photos/id/1036/600/400', // forest/nature
        tag: '🌍 Berita Iklim',
        title: 'Suhu Bumi Naik 1.5°C — Apa Dampaknya?',
        desc: 'PBB memperingatkan ambang batas kritis sudah semakin dekat.',
        color: 'rgba(6,78,59,0.82)'
    },
    {
        img: 'https://picsum.photos/id/119/600/400', // solar/energy
        tag: '⚡ Energi Hijau',
        title: 'Panel Surya Kini Lebih Murah 90% dari 2010',
        desc: 'Revolusi energi terbarukan membuka peluang baru bagi negara berkembang.',
        color: 'rgba(30,58,95,0.82)'
    },
    {
        img: 'https://picsum.photos/id/883/600/400', // cycling
        tag: '🚴 Transportasi',
        title: 'Bike-to-School: Gerakan Sekolah Hijau SMK 3',
        desc: 'Siswa X RPL 2 berhasil hemat 500 kg CO₂ hanya dalam sebulan!',
        color: 'rgba(120,53,15,0.82)'
    },
    {
        img: 'https://picsum.photos/id/1074/600/400', // recycling/waste
        tag: '♻️ Zero Waste',
        title: 'Jember Targetkan Zero Waste 2027',
        desc: 'Pemerintah daerah gandeng sekolah-sekolah untuk program daur ulang masif.',
        color: 'rgba(74,4,78,0.82)'
    }
];

let carouselIdx = 0;
let carouselTimer = null;

function renderCarousel() {
    const track = document.getElementById('carousel-track');
    const dotsEl = document.getElementById('carousel-dots');
    if (!track) return;

    track.innerHTML = carouselNews.map((n,idx) => `
        <div class="carousel-slide" style="position:relative;min-width:100%;height:100%;overflow:hidden;cursor:pointer;" onclick="openNewsModal(${idx})">
            <img src="${n.img}" alt="${n.title}" style="width:100%;height:100%;object-fit:cover;display:block;transition:transform 0.4s ease;" loading="lazy" onerror="this.style.display='none';this.parentElement.style.background='linear-gradient(135deg,#064e3b,#10b981)'" onmouseover="this.style.transform='scale(1.04)'" onmouseout="this.style.transform='scale(1)'">
            <div style="position:absolute;inset:0;background:linear-gradient(to top, ${n.color} 0%, rgba(0,0,0,0.2) 50%, transparent 100%);display:flex;flex-direction:column;justify-content:flex-end;padding:20px;">
                <div style="font-size:10px;font-weight:800;color:rgba(255,255,255,0.8);letter-spacing:2px;text-transform:uppercase;margin-bottom:5px;">${n.tag}</div>
                <div style="color:#fff;font-weight:800;font-size:15px;line-height:1.3;text-shadow:0 1px 4px rgba(0,0,0,0.4);">${n.title}</div>
                <div style="color:rgba(255,255,255,0.75);font-size:11px;margin-top:5px;line-height:1.4;">${n.desc}</div>
                <div style="color:rgba(255,255,255,0.5);font-size:10px;margin-top:8px;font-weight:600;">Klik untuk baca selengkapnya →</div>
            </div>
        </div>`).join('');

    dotsEl.innerHTML = carouselNews.map((_,i) =>
        `<div class="carousel-dot ${i===0?'active':''}" onclick="goToSlide(${i})"></div>`
    ).join('');
}

function goToSlide(idx) {
    carouselIdx = (idx + carouselNews.length) % carouselNews.length;
    const track = document.getElementById('carousel-track');
    if (track) track.style.transform = `translateX(-${carouselIdx * 100}%)`;
    document.querySelectorAll('.carousel-dot').forEach((d,i) => {
        d.classList.toggle('active', i === carouselIdx);
    });
}

function carouselNav(dir) {
    goToSlide(carouselIdx + dir);
    // restart auto-scroll
    clearInterval(carouselTimer);
    carouselTimer = setInterval(() => goToSlide(carouselIdx + 1), 2000);
}

function startCarouselAuto() {
    carouselTimer = setInterval(() => goToSlide(carouselIdx + 1), 2000);
}

// ====================== SETTINGS PAGE ======================
function showSettingsSection(section) {
    ['notif','tema','keamanan','tentang'].forEach(s => {
        const el = document.getElementById(`settings-${s}`);
        if (el) el.classList.toggle('hidden', s !== section);
    });
    document.querySelectorAll('.settings-menu-item').forEach((el,i) => {
        const sections = ['notif','tema','keamanan','tentang'];
        el.classList.toggle('active', sections[i] === section);
    });
}

// ====================== THEME SYSTEM ======================
const themes = {
    eco: {
        name: 'Eco Green',
        '--green-1': '#064e3b', '--green-2': '#065f46', '--green-3': '#10b981',
        '--green-4': '#34d399', '--green-5': '#a7f3d0', '--amber': '#f59e0b',
        ecoBg: 'linear-gradient(135deg,#064e3b 0%,#10b981 60%,#34d399 100%)',
        ecoLight: 'linear-gradient(135deg,#ecfdf5,#d1fae5)',
        navBg: 'linear-gradient(90deg,#10b981,#34d399)',
        btnBg: 'linear-gradient(135deg,#059669,#10b981)',
        panelBg: 'linear-gradient(135deg,#ecfdf5,#d1fae5)',
        panelBorder: '#a7f3d0',
        accentText: '#065f46',
    },
    ocean: {
        name: 'Ocean Blue',
        '--green-1': '#1e3a5f', '--green-2': '#1e40af', '--green-3': '#0ea5e9',
        '--green-4': '#38bdf8', '--green-5': '#bae6fd', '--amber': '#f59e0b',
        ecoBg: 'linear-gradient(135deg,#1e3a5f 0%,#0ea5e9 60%,#38bdf8 100%)',
        ecoLight: 'linear-gradient(135deg,#eff6ff,#dbeafe)',
        navBg: 'linear-gradient(90deg,#0ea5e9,#38bdf8)',
        btnBg: 'linear-gradient(135deg,#1d4ed8,#0ea5e9)',
        panelBg: 'linear-gradient(135deg,#eff6ff,#dbeafe)',
        panelBorder: '#bae6fd',
        accentText: '#1e40af',
    },
    earth: {
        name: 'Earth Gold',
        '--green-1': '#78350f', '--green-2': '#92400e', '--green-3': '#f59e0b',
        '--green-4': '#fbbf24', '--green-5': '#fef3c7', '--amber': '#f59e0b',
        ecoBg: 'linear-gradient(135deg,#78350f 0%,#f59e0b 60%,#fcd34d 100%)',
        ecoLight: 'linear-gradient(135deg,#fffbeb,#fef3c7)',
        navBg: 'linear-gradient(90deg,#f59e0b,#fbbf24)',
        btnBg: 'linear-gradient(135deg,#b45309,#f59e0b)',
        panelBg: 'linear-gradient(135deg,#fffbeb,#fef3c7)',
        panelBorder: '#fde68a',
        accentText: '#92400e',
    },
    forest: {
        name: 'Forest',
        '--green-1': '#14532d', '--green-2': '#166534', '--green-3': '#4ade80',
        '--green-4': '#86efac', '--green-5': '#dcfce7', '--amber': '#facc15',
        ecoBg: 'linear-gradient(135deg,#14532d 0%,#16a34a 60%,#4ade80 100%)',
        ecoLight: 'linear-gradient(135deg,#f0fdf4,#dcfce7)',
        navBg: 'linear-gradient(90deg,#22c55e,#4ade80)',
        btnBg: 'linear-gradient(135deg,#15803d,#4ade80)',
        panelBg: 'linear-gradient(135deg,#f0fdf4,#dcfce7)',
        panelBorder: '#86efac',
        accentText: '#166534',
    },
    slate: {
        name: 'Slate Dark',
        '--green-1': '#1e293b', '--green-2': '#334155', '--green-3': '#64748b',
        '--green-4': '#94a3b8', '--green-5': '#e2e8f0', '--amber': '#f59e0b',
        ecoBg: 'linear-gradient(135deg,#1e293b 0%,#475569 60%,#64748b 100%)',
        ecoLight: 'linear-gradient(135deg,#f8fafc,#f1f5f9)',
        navBg: 'linear-gradient(90deg,#475569,#94a3b8)',
        btnBg: 'linear-gradient(135deg,#334155,#64748b)',
        panelBg: 'linear-gradient(135deg,#f8fafc,#f1f5f9)',
        panelBorder: '#cbd5e1',
        accentText: '#334155',
    }
};
let selectedTheme = 'eco';

function selectTheme(el, theme) {
    document.querySelectorAll('.theme-swatch').forEach(s => s.classList.remove('selected'));
    el.classList.add('selected');
    selectedTheme = theme;
    const t = themes[theme];
    if (t) {
        const nameEl = document.getElementById('theme-preview-name');
        if (nameEl) nameEl.textContent = t.name;
        // Live preview: update the settings panel card background immediately
        const temaPanelEl = document.getElementById('settings-tema');
        if (temaPanelEl) {
            temaPanelEl.style.background = t.panelBg;
            temaPanelEl.style.borderColor = t.panelBorder;
        }
    }
}

function applySelectedTheme() {
    const t = themes[selectedTheme];
    if (!t) return;
    const app = document.getElementById('app-wrapper');
    if (!app) return;

    // Set all CSS custom properties on app-wrapper
    const vars = {
        '--green-1': t['--green-1'],
        '--green-2': t['--green-2'],
        '--green-3': t['--green-3'],
        '--green-4': t['--green-4'],
        '--green-5': t['--green-5'],
        '--theme-eco-bg': t.ecoBg,
        '--theme-eco-light': t.ecoLight,
        '--theme-nav-bg': t.navBg,
        '--theme-btn-bg': t.btnBg,
    };
    Object.entries(vars).forEach(([k, v]) => app.style.setProperty(k, v));

    // Update .eco-bg elements
    document.querySelectorAll('#app-wrapper .eco-bg').forEach(el => { el.style.background = t.ecoBg; });
    document.querySelectorAll('#app-wrapper .eco-bg-light').forEach(el => { el.style.background = t.ecoLight; });

    // Update nav active links
    document.querySelectorAll('#app-wrapper .nav-active').forEach(el => { el.style.background = t.navBg; });

    // Update buttons
    document.querySelectorAll('#app-wrapper .btn-primary').forEach(el => { el.style.background = t.btnBg; });
    document.querySelectorAll('#app-wrapper .btn-outline').forEach(el => {
        el.style.borderColor = t['--green-3'];
        el.style.color = t['--green-2'];
    });

    // Update settings menu active items
    document.querySelectorAll('#app-wrapper .settings-menu-item.active').forEach(el => { el.style.background = t.navBg; });

    // Update badge-green
    document.querySelectorAll('#app-wrapper .badge-green').forEach(el => {
        el.style.background = t['--green-5'];
        el.style.color = t['--green-1'];
    });

    // Update settings tema panel card itself
    const temaPanelEl = document.getElementById('settings-tema');
    if (temaPanelEl) {
        temaPanelEl.style.background = t.panelBg;
        temaPanelEl.style.borderColor = t.panelBorder;
    }

    // Dynamic style overrides for focus/tab/accent
    const style = document.getElementById('theme-dynamic-style') || (() => {
        const s = document.createElement('style');
        s.id = 'theme-dynamic-style';
        document.head.appendChild(s);
        return s;
    })();
    style.textContent = `
        #app-wrapper input[type=range] { accent-color: ${t['--green-3']}; }
        #app-wrapper input[type=number]:focus, #app-wrapper select:focus { border-color: ${t['--green-3']} !important; }
        #app-wrapper .tab-btn:hover { color: ${t['--green-3']}; }
        #app-wrapper .tab-active { border-bottom-color:${t['--green-3']} !important; color:${t['--green-2']} !important; }
        #app-wrapper .sidebar-link:hover { background: ${t.ecoLight}; }
        #app-wrapper .settings-toggle.on { background: ${t.btnBg}; }
        #app-wrapper .settings-menu-item:hover { color: ${t['--green-2']}; }
        #app-wrapper .lb-row:hover { background: ${t.ecoLight}; }
        #app-wrapper .lb-my-row { background:${t.ecoLight};border-left:4px solid ${t['--green-3']}; }
        #app-wrapper .btn-primary:hover { box-shadow: 0 12px 32px ${t['--green-3']}44; }
    `;

    showToast(`🎨 Tema "${t.name}" berhasil diterapkan!`);
}

// ====================== PROFILE PHOTO UPLOAD ======================
function handleAvatarUpload(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];
    const reader = new FileReader();
    reader.onload = function(e) {
        // Update all avatar images across the app
        const src = e.target.result;
        document.querySelectorAll('#profile-avatar-img, [src*="picsum.photos"]').forEach(img => {
            img.src = src;
        });
        showToast('✅ Foto profil berhasil diperbarui!');
    };
    reader.readAsDataURL(file);
}

// ====================== EDU POPUP WITH ANIMATIONS ======================
// ====================== EDU ANIMATIONS: 3D Three.js Canvases ======================
// Instead of static SVGs, each popup now gets a live 3D canvas
// Edu animations: Spline/Lottie containers — ganti URL dengan animasi 3D relevan
// Modul 0: Emisi Karbon → animasi molekul CO2 / asap
// Modul 1: Transportasi → animasi mobil/motor bergerak  
// Modul 2: Energi Rumah → animasi panel surya / listrik
// Modul 3: Emisi Makanan → animasi orang makan / makanan
// Modul 4: Sampah → animasi daur ulang / tong sampah
const eduAnimations = {
    0: `<div style="width:100%;height:160px;border-radius:12px;background:#0a2018;position:relative;overflow:hidden;">
            <!-- Spline: ganti URL dengan animasi molekul CO2 atau asap -->
            <!-- <spline-viewer url="YOUR_SPLINE_CO2_URL" style="width:100%;height:100%;"></spline-viewer> -->
            <div class="lottie-container" data-url="YOUR_LOTTIE_CO2_URL" style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                <canvas id="edu3d-0" style="width:100%;height:100%;display:block;border-radius:12px;background:#0a2018;"></canvas>
            </div>
            <div style="position:absolute;bottom:8px;left:50%;transform:translateX(-50%);font-size:9px;color:rgba(110,231,183,0.5);white-space:nowrap;font-weight:700;letter-spacing:1px;">⬆️ Ganti URL: Animasi Molekul CO₂</div>
        </div>`,
    1: `<div style="width:100%;height:160px;border-radius:12px;background:#0f1a26;position:relative;overflow:hidden;">
            <!-- Spline: ganti URL dengan animasi mobil/motor -->
            <!-- <spline-viewer url="YOUR_SPLINE_TRANSPORT_URL" style="width:100%;height:100%;"></spline-viewer> -->
            <div class="lottie-container" data-url="YOUR_LOTTIE_TRANSPORT_URL" style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                <canvas id="edu3d-1" style="width:100%;height:100%;display:block;border-radius:12px;background:#0f1a26;"></canvas>
            </div>
            <div style="position:absolute;bottom:8px;left:50%;transform:translateX(-50%);font-size:9px;color:rgba(147,197,253,0.5);white-space:nowrap;font-weight:700;letter-spacing:1px;">⬆️ Ganti URL: Animasi Kendaraan/Transportasi</div>
        </div>`,
    2: `<div style="width:100%;height:160px;border-radius:12px;background:#1a0f2e;position:relative;overflow:hidden;">
            <!-- Spline: ganti URL dengan animasi panel surya / bola lampu -->
            <!-- <spline-viewer url="YOUR_SPLINE_ENERGY_URL" style="width:100%;height:100%;"></spline-viewer> -->
            <div class="lottie-container" data-url="YOUR_LOTTIE_ENERGY_URL" style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                <canvas id="edu3d-2" style="width:100%;height:100%;display:block;border-radius:12px;background:#1a0f2e;"></canvas>
            </div>
            <div style="position:absolute;bottom:8px;left:50%;transform:translateX(-50%);font-size:9px;color:rgba(196,181,253,0.5);white-space:nowrap;font-weight:700;letter-spacing:1px;">⬆️ Ganti URL: Animasi Energi/Panel Surya</div>
        </div>`,
    3: `<div style="width:100%;height:160px;border-radius:12px;background:#1a100a;position:relative;overflow:hidden;">
            <!-- Spline: ganti URL dengan animasi makanan / orang makan -->
            <!-- <spline-viewer url="YOUR_SPLINE_FOOD_URL" style="width:100%;height:100%;"></spline-viewer> -->
            <div class="lottie-container" data-url="YOUR_LOTTIE_FOOD_URL" style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                <canvas id="edu3d-3" style="width:100%;height:100%;display:block;border-radius:12px;background:#1a100a;"></canvas>
            </div>
            <div style="position:absolute;bottom:8px;left:50%;transform:translateX(-50%);font-size:9px;color:rgba(252,211,77,0.5);white-space:nowrap;font-weight:700;letter-spacing:1px;">⬆️ Ganti URL: Animasi Makanan/Orang Makan</div>
        </div>`,
    4: `<div style="width:100%;height:160px;border-radius:12px;background:#0d1a10;position:relative;overflow:hidden;">
            <!-- Spline: ganti URL dengan animasi daur ulang / tong sampah -->
            <!-- <spline-viewer url="YOUR_SPLINE_RECYCLE_URL" style="width:100%;height:100%;"></spline-viewer> -->
            <div class="lottie-container" data-url="YOUR_LOTTIE_RECYCLE_URL" style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                <canvas id="edu3d-4" style="width:100%;height:100%;display:block;border-radius:12px;background:#0d1a10;"></canvas>
            </div>
            <div style="position:absolute;bottom:8px;left:50%;transform:translateX(-50%);font-size:9px;color:rgba(163,230,53,0.5);white-space:nowrap;font-weight:700;letter-spacing:1px;">⬆️ Ganti URL: Animasi Daur Ulang/Sampah</div>
        </div>`,
};

function initEdu3DCanvas(idx) {
    if (typeof THREE === 'undefined') return;
    const canvasId = 'edu3d-' + idx;
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;

    // Scene configs per module
    const configs = [
        // 0: Carbon/CO2 molecules floating
        { particleColor: 0x6ee7b7, shapeColor: 0x10b981, bgEmit: 0x022c1a, label: 'Molekul CO₂', shape: 'sphere' },
        // 1: Road/transport (green+blue)
        { particleColor: 0x93c5fd, shapeColor: 0x3b82f6, bgEmit: 0x0c1a2e, label: 'Emisi Kendaraan', shape: 'icosa' },
        // 2: Energy/electricity (purple)
        { particleColor: 0xc4b5fd, shapeColor: 0x7c3aed, bgEmit: 0x130e24, label: 'Energi & Listrik', shape: 'octa' },
        // 3: Food (amber/warm)
        { particleColor: 0xfcd34d, shapeColor: 0xf59e0b, bgEmit: 0x221506, label: 'Jejak Karbon Pangan', shape: 'tetra' },
        // 4: Waste (green lime)
        { particleColor: 0xa3e635, shapeColor: 0x65a30d, bgEmit: 0x0a180d, label: 'Sampah & Daur Ulang', shape: 'icosa' },
    ];

    const cfg = configs[idx] || configs[0];
    const T = THREE;
    const renderer = new T.WebGLRenderer({ canvas, alpha: true, antialias: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setSize(canvas.offsetWidth || 300, canvas.offsetHeight || 160, false);

    const scene = new T.Scene();
    const camera = new T.PerspectiveCamera(55, (canvas.offsetWidth || 300) / (canvas.offsetHeight || 160), 0.1, 100);
    camera.position.z = 8;

    // Lights
    scene.add(new T.AmbientLight(0xffffff, 0.6));
    const pt = new T.PointLight(cfg.shapeColor, 3, 20);
    pt.position.set(3, 3, 5);
    scene.add(pt);
    const pt2 = new T.PointLight(cfg.particleColor, 1.5, 15);
    pt2.position.set(-3, -2, 4);
    scene.add(pt2);

    // Main 3D shape
    let geo;
    if (cfg.shape === 'sphere') geo = new T.SphereGeometry(1.2, 16, 16);
    else if (cfg.shape === 'icosa') geo = new T.IcosahedronGeometry(1.1, 0);
    else if (cfg.shape === 'octa') geo = new T.OctahedronGeometry(1.1, 0);
    else geo = new T.TetrahedronGeometry(1.1, 0);

    const wireGeo = cfg.shape === 'sphere' ? new T.SphereGeometry(1.2, 8, 8) : geo.clone();
    const mainMesh = new T.Mesh(geo, new T.MeshStandardMaterial({
        color: cfg.shapeColor, roughness: 0.2, metalness: 0.7,
        transparent: true, opacity: 0.35
    }));
    const wireMesh = new T.Mesh(wireGeo, new T.MeshStandardMaterial({
        color: cfg.particleColor, wireframe: true, transparent: true, opacity: 0.5
    }));
    mainMesh.position.x = -1.5;
    wireMesh.position.x = 1.5;
    scene.add(mainMesh, wireMesh);

    // Particle cloud
    const pCount = 120;
    const pPos = new Float32Array(pCount * 3);
    for (let i = 0; i < pCount; i++) {
        pPos[i*3]   = (Math.random()-0.5)*12;
        pPos[i*3+1] = (Math.random()-0.5)*7;
        pPos[i*3+2] = (Math.random()-0.5)*6 - 2;
    }
    const pGeo = new T.BufferGeometry();
    pGeo.setAttribute('position', new T.BufferAttribute(pPos, 3));
    const pts = new T.Points(pGeo, new T.PointsMaterial({
        color: cfg.particleColor, size: 0.07, transparent: true, opacity: 0.55, sizeAttenuation: true
    }));
    scene.add(pts);

    let t = 0;
    function loop() {
        t += 0.016;
        mainMesh.rotation.x += 0.008; mainMesh.rotation.y += 0.012;
        wireMesh.rotation.x -= 0.009; wireMesh.rotation.y += 0.015;
        mainMesh.position.y = Math.sin(t) * 0.25;
        wireMesh.position.y = -Math.sin(t + 1) * 0.2;
        pts.rotation.y += 0.003;
        // drift particles up
        const a = pGeo.attributes.position.array;
        for (let i = 1; i < pCount*3; i+=3) { a[i] += 0.012; if (a[i]>3.5) a[i]=-3.5; }
        pGeo.attributes.position.needsUpdate = true;
        renderer.render(scene, camera);
        canvas._animId = requestAnimationFrame(loop);
    }
    loop();
    canvas._renderer = renderer;
}


function openEduPopup(idx) {
    const m = eduModules[idx];
    const isLocked = m.status === 'locked';

    const keyPoints = {
        0: ['Gas CO₂ menyebabkan efek rumah kaca', 'Setiap 1°C kenaikan suhu berdampak besar', 'Bahan bakar fosil adalah penyebab utama', 'Es kutub mencair akibat pemanasan global'],
        1: ['Motor bensin: 0.21 kg CO₂ per km', 'Mobil bensin: 0.41 kg CO₂ per km', 'Transportasi publik hemat 70% emisi', 'Bersepeda = 0 emisi karbon!'],
        2: ['AC 1 jam menghasilkan 0.8 kg CO₂', 'Set AC di 25-26°C hemat 10% energi', 'Cabut charger saat tidak dipakai', 'Panel surya kurangi emisi hingga 93%'],
        3: ['Daging sapi: 27 kg CO₂ per 1 kg', 'Sayuran: hanya 0.4–2 kg CO₂ per kg', 'Kurangi daging 1x/minggu = 160 kg CO₂/tahun', '"Senin Tanpa Daging" langkah mudah & efektif'],
        4: ['Sampah organik hasilkan metana', 'Metana 80x lebih kuat dari CO₂', 'Kompos rumah tangga solusi efektif', 'Bank sampah = nilai ekonomi + ramah lingkungan']
    };

    const overlay = document.createElement('div');
    overlay.className = 'edu-popup-overlay';
    overlay.id = 'edu-popup';
    overlay.innerHTML = `
        <div class="edu-popup-box" style="width:calc(100% - 40px); max-width:560px;">
            <!-- Animation area -->
            <div class="edu-popup-anim-area" style="background:${isLocked?'#f1f5f9':'#ecfdf5'}">
                ${isLocked ? `<div class="text-center"><div class="text-6xl mb-2">🔒</div><div class="text-slate-500 font-medium">Modul Terkunci</div></div>` : (eduAnimations[idx] || '<div class="text-6xl">'+m.icon+'</div>')}
            </div>
            <!-- Content -->
            <div class="p-6">
                <div class="flex items-start justify-between gap-4 mb-4">
                    <div>
                        <h2 class="font-black text-xl text-slate-800">${m.title}</h2>
                        <p class="text-slate-500 text-sm mt-1">${m.desc}</p>
                    </div>
                    ${m.status === 'done' ? '<span class="badge badge-green flex-shrink-0">Selesai ✓</span>' : m.status === 'ongoing' ? '<span class="badge badge-amber flex-shrink-0">Sedang Belajar</span>' : '<span class="badge flex-shrink-0">🔒 Terkunci</span>'}
                </div>
                ${isLocked ? `
                    <div class="bg-slate-50 rounded-2xl p-4 text-center text-slate-400 text-sm">
                        Selesaikan modul sebelumnya untuk membuka materi ini.
                    </div>
                ` : `
                    <div class="text-sm text-slate-600 leading-relaxed mb-4">${m.content}</div>
                    <div class="bg-green-50 rounded-2xl p-4 border border-green-100">
                        <div class="font-bold text-green-800 text-sm mb-3">📌 Poin-Poin Utama</div>
                        <ul class="space-y-2">
                            ${(keyPoints[idx]||[]).map(p=>`
                                <li class="flex items-start gap-2 text-sm text-slate-700">
                                    <div class="w-5 h-5 rounded-full bg-green-500 flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <i class="fa-solid fa-check text-white text-[9px]"></i>
                                    </div>
                                    ${p}
                                </li>`).join('')}
                        </ul>
                    </div>
                    <div class="flex gap-3 mt-4">
                        <button onclick="downloadModule(${idx})" class="btn-outline text-sm py-2 px-4">
                            <i class="fa-solid fa-download"></i> Download
                        </button>
                        ${m.status !== 'done' ? `<button onclick="markModuleDone(${idx});closeEduPopup()" class="btn-primary text-sm py-2 px-4">
                            <i class="fa-solid fa-check"></i> Tandai Selesai
                        </button>` : ''}
                    </div>
                `}
            </div>
            <button onclick="closeEduPopup()" class="w-full py-3 text-slate-400 text-sm hover:text-slate-600 transition border-t">
                ✕ Tutup
            </button>
        </div>`;
    overlay.addEventListener('click', e => { if (e.target === overlay) closeEduPopup(); });
    document.body.appendChild(overlay);
    // Initialize 3D canvas after DOM insertion (small delay for layout)
    if (!isLocked) {
        setTimeout(() => initEdu3DCanvas(idx), 80);
    }
}

function closeEduPopup() {
    const popup = document.getElementById('edu-popup');
    if (popup) {
        // Clean up any active 3D renderers
        popup.querySelectorAll('canvas[id^="edu3d-"]').forEach(c => {
            if (c._animId) cancelAnimationFrame(c._animId);
            if (c._renderer) { c._renderer.dispose(); c._renderer = null; }
        });
        popup.style.opacity = '0';
        popup.style.transition = 'opacity 0.3s ease';
        setTimeout(() => popup.remove(), 300);
    }
}

function downloadModule(idx) {
    const m = eduModules[idx];
    const content = `MATERI EDUKASI — GAYA HIDUP HIJAU\nMy Carbon Tracker • SMK Negeri 3 Jember\n${'='.repeat(50)}\n\n${m.title}\n${'-'.repeat(m.title.length)}\n\n${m.desc}\n\n${m.content}\n\n© 2026 SMK Negeri 3 Jember`;
    const blob = new Blob([content], {type:'text/plain;charset=utf-8'});
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url; a.download = `Materi_${m.title.replace(/\s+/g,'-')}.txt`;
    a.click(); URL.revokeObjectURL(url);
    showToast(`📄 Materi "${m.title}" berhasil didownload!`);
}

function downloadAllModules() {
    let allContent = `SEMUA MATERI EDUKASI — GAYA HIDUP HIJAU\nMy Carbon Tracker • SMK Negeri 3 Jember\n${'='.repeat(50)}\n\n`;
    eduModules.forEach((m, i) => {
        allContent += `${i+1}. ${m.title}\n${'-'.repeat(m.title.length+3)}\n\n${m.desc}\n\n${m.content}\n\n`;
    });
    allContent += `© 2026 SMK Negeri 3 Jember`;
    const blob = new Blob([allContent], {type:'text/plain;charset=utf-8'});
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url; a.download = 'Semua_Materi_Edukasi_Karbon.txt';
    a.click(); URL.revokeObjectURL(url);
    showToast('📦 Semua materi berhasil didownload!');
}

// ====================== DAILY TIPS WIDGET ======================
const dailyTips = [
    { icon: '🚲', text: 'Ganti perjalanan pendek dengan sepeda atau jalan kaki. Hemat 0.2 kg CO₂ per km!' },
    { icon: '🌱', text: 'Tanam satu pohon bulan ini. Satu pohon menyerap 22 kg CO₂ per tahun.' },
    { icon: '💡', text: 'Matikan lampu saat keluar ruangan. Hemat energi = hemat emisi karbon.' },
    { icon: '🥗', text: 'Coba "Senin Tanpa Daging". Kurangi konsumsi daging sapi bisa hemat 160 kg CO₂/tahun.' },
    { icon: '♻️', text: 'Pilah sampah organik & anorganik. Sampah organik yang dikompos mengurangi gas metana.' },
    { icon: '🚌', text: 'Gunakan transportasi umum. Naik bus hemat 70% emisi dibanding kendaraan pribadi.' },
    { icon: '🌞', text: 'Jemur pakaian di bawah sinar matahari, bukan pengering listrik. Hemat 3 kg CO₂/siklus.' },
    { icon: '💧', text: 'Hemat air mandi — mandi 5 menit lebih singkat hemat energi pemanas air.' },
    { icon: '📱', text: 'Cabut charger saat tidak dipakai. Charger idle tetap menarik listrik (phantom load).' },
    { icon: '🛍️', text: 'Bawa tas belanja sendiri. Satu kantong plastik = 0.02 kg CO₂ yang bisa dicegah.' },
];
let tipIdx = 0;
let tipTimer = null;

function renderTipDots() {
    const dotsEl = document.getElementById('tip-dots');
    if (!dotsEl) return;
    dotsEl.innerHTML = dailyTips.map((_, i) =>
        `<div style="width:${i===tipIdx?'20px':'6px'};height:6px;border-radius:999px;background:${i===tipIdx?'var(--green-3,#10b981)':'#e2e8f0'};transition:all .3s;cursor:pointer;" onclick="goToTip(${i})"></div>`
    ).join('');
}

function showTip(idx, dir = 1) {
    tipIdx = (idx + dailyTips.length) % dailyTips.length;
    const iconEl = document.getElementById('tip-icon');
    const textEl = document.getElementById('tip-text');
    const contentEl = document.getElementById('tip-content');
    if (!iconEl || !textEl) return;

    contentEl.style.opacity = '0';
    contentEl.style.transform = `translateX(${dir * 20}px)`;
    setTimeout(() => {
        iconEl.textContent = dailyTips[tipIdx].icon;
        textEl.textContent = dailyTips[tipIdx].text;
        contentEl.style.opacity = '1';
        contentEl.style.transform = 'translateX(0)';
        contentEl.style.transition = 'opacity 0.4s ease, transform 0.4s cubic-bezier(0.34,1.2,0.64,1)';
        renderTipDots();
    }, 200);
}

function nextTip() {
    clearInterval(tipTimer);
    showTip(tipIdx + 1, 1);
    startTipTimer();
}

function goToTip(idx) {
    clearInterval(tipTimer);
    showTip(idx, 1);
    startTipTimer();
}

function startTipTimer() {
    tipTimer = setInterval(() => showTip(tipIdx + 1, 1), 8000);
}

// ====================== SPLINE / LOTTIE 3D CONTAINERS ======================
// These containers are ready for your 3D animations.
// To use Spline: replace YOUR_SPLINE_URL with your Spline scene URL
// To use LottieFiles: replace YOUR_LOTTIE_URL with your .lottie or .json file URL

function injectSplineViewers() {
    // Load Spline viewer web component
    if (!document.getElementById('spline-viewer-script')) {
        const s = document.createElement('script');
        s.id = 'spline-viewer-script';
        s.type = 'module';
        s.src = 'https://unpkg.com/@splinetool/viewer@1.9.82/build/spline-viewer.js';
        document.head.appendChild(s);
    }
    // Load dotLottie player
    if (!document.getElementById('lottie-player-script')) {
        const s = document.createElement('script');
        s.id = 'lottie-player-script';
        s.src = 'https://unpkg.com/@dotlottie/player-component@2.7.12/dist/dotlottie-player.mjs';
        s.type = 'module';
        document.head.appendChild(s);
    }

    // Inject into page containers that have placeholder class
    document.querySelectorAll('.spline-container[data-url]').forEach(el => {
        if (el.querySelector('spline-viewer')) return;
        const url = el.dataset.url;
        if (url && url !== 'YOUR_SPLINE_URL') {
            el.innerHTML = `<spline-viewer url="${url}" style="width:100%;height:100%;"></spline-viewer>`;
        }
    });
    document.querySelectorAll('.lottie-container[data-url]').forEach(el => {
        if (el.querySelector('dotlottie-player')) return;
        const url = el.dataset.url;
        if (url && url !== 'YOUR_LOTTIE_URL') {
            el.innerHTML = `<dotlottie-player src="${url}" autoplay loop style="width:100%;height:100%;"></dotlottie-player>`;
        }
    });
}
// Lazy-load Three.js and init when pages are shown
function initThreeJS() {
    if (window.THREE) { setupAllCanvases(); return; }
    const script = document.createElement('script');
    script.src = 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js';
    script.onload = setupAllCanvases;
    document.head.appendChild(script);
}

function makeParticleScene(canvasId, config) {
    const canvas = document.getElementById(canvasId);
    if (!canvas || !window.THREE) return null;
    const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    const w = canvas.offsetWidth, h = canvas.offsetHeight;
    renderer.setSize(w, h);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(60, w / h, 0.1, 1000);
    camera.position.z = config.camZ || 5;

    // Particle geometry
    const count = config.count || 80;
    const geo = new THREE.BufferGeometry();
    const pos = new Float32Array(count * 3);
    const sizes = new Float32Array(count);
    const spread = config.spread || 8;
    for (let i = 0; i < count; i++) {
        pos[i*3]   = (Math.random()-0.5)*spread;
        pos[i*3+1] = (Math.random()-0.5)*spread * 0.6;
        pos[i*3+2] = (Math.random()-0.5)*spread * 0.5;
        sizes[i] = Math.random() * 0.06 + 0.02;
    }
    geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));

    const mat = new THREE.PointsMaterial({
        color: config.color || 0x34d399,
        size: 0.07, transparent: true, opacity: 0.8,
        sizeAttenuation: true
    });
    const particles = new THREE.Points(geo, mat);
    scene.add(particles);

    // Add floating geometric shapes
    const shapes = [];
    const shapeCount = config.shapes || 5;
    for (let i = 0; i < shapeCount; i++) {
        let geo2;
        const r = Math.random();
        if (r < 0.33) geo2 = new THREE.IcosahedronGeometry(0.15 + Math.random()*0.2, 0);
        else if (r < 0.66) geo2 = new THREE.OctahedronGeometry(0.12 + Math.random()*0.18, 0);
        else geo2 = new THREE.TetrahedronGeometry(0.1 + Math.random()*0.15, 0);
        const mat2 = new THREE.MeshBasicMaterial({
            color: config.color || 0x10b981,
            wireframe: true, transparent: true, opacity: 0.3
        });
        const mesh = new THREE.Mesh(geo2, mat2);
        mesh.position.set(
            (Math.random()-0.5)*6,
            (Math.random()-0.5)*3,
            (Math.random()-0.5)*3
        );
        mesh.userData = {
            rx: (Math.random()-0.5)*0.01,
            ry: (Math.random()-0.5)*0.01,
            fy: Math.random()*0.002+0.001,
            initY: mesh.position.y,
            phase: Math.random()*Math.PI*2
        };
        scene.add(mesh);
        shapes.push(mesh);
    }

    let animId;
    let t = 0;
    function animate() {
        animId = requestAnimationFrame(animate);
        t += 0.01;
        particles.rotation.y += 0.0015;
        particles.rotation.x += 0.0005;
        shapes.forEach(m => {
            m.rotation.x += m.userData.rx;
            m.rotation.y += m.userData.ry;
            m.position.y = m.userData.initY + Math.sin(t + m.userData.phase) * 0.3;
        });
        renderer.render(scene, camera);
    }
    animate();

    return { renderer, scene, camera, animId };
}

function setupAllCanvases() {
    // Hero banner canvases (lighter, subtle)
    makeParticleScene('edu-hero-canvas',  { color: 0x34d399, count: 80, spread: 14, shapes: 5, camZ: 7 });
    makeParticleScene('lb-hero-canvas',   { color: 0x38bdf8, count: 70, spread: 12, shapes: 4, camZ: 6 });
    makeParticleScene('calc-hero-canvas', { color: 0x6ee7b7, count: 60, spread: 10, shapes: 3, camZ: 6 });
    // Feature canvases (richer particles)
    makeParticleScene('edu-3d-canvas',    { color: 0x34d399, count: 120, spread: 12, shapes: 8, camZ: 5 });
    makeParticleScene('calc-3d-canvas',   { color: 0x6ee7b7, count: 90,  spread: 9,  shapes: 5, camZ: 5 });
    makeParticleScene('edu-earth-canvas', { color: 0x22c55e, count: 160, spread: 16, shapes: 12, camZ: 6 });
    // Eco character scene for leaderboard
    buildEcoCharacterScene();
}


// ====================== ECO GUIDE TIP (Leaderboard Character) ======================
const ecoGuideTips = [
    '🚲 Bersepeda 5 km/hari = hemat 400 kg CO₂ setahun!',
    '💡 Matikan lampu saat keluar ruangan. 1 jam lampu = 0.05 kg CO₂',
    '🥗 "Senin Tanpa Daging" bisa hemat 160 kg CO₂ per tahun!',
    '♻️ Pilah sampah organik & plastik untuk kurangi gas metana',
    '🚌 Naik angkot/bus hemat 70% emisi vs kendaraan pribadi',
    '🌱 Tanam pohon! 1 pohon serap 22 kg CO₂ per tahun',
    '📱 Cabut charger saat tidak dipakai — phantom load nyata!',
    '🌞 Jemur pakaian di matahari, bukan pengering listrik',
    '🛍️ Bawa tas belanja sendiri, hindari plastik sekali pakai',
    '❄️ Set AC di 25°C, hemat 10% emisi per derajat',
];

let ecoGuideSpeechBubble = null;

function showEcoGuideTip() {
    // Remove existing bubble
    if (ecoGuideSpeechBubble) {
        ecoGuideSpeechBubble.remove();
        ecoGuideSpeechBubble = null;
    }

    // Pick random tip
    const tip = ecoGuideTips[Math.floor(Math.random() * ecoGuideTips.length)];

    // Create speech bubble
    const bubble = document.createElement('div');
    bubble.id = 'eco-guide-bubble';
    bubble.style.cssText = `
        position: absolute;
        bottom: 100px;
        left: 50%;
        transform: translateX(-50%) scale(0.8);
        background: rgba(6,15,10,0.95);
        backdrop-filter: blur(16px);
        border: 1.5px solid rgba(52,211,153,0.5);
        border-radius: 20px;
        padding: 16px 20px;
        max-width: 260px;
        z-index: 10;
        font-size: 13px;
        font-weight: 600;
        color: #a7f3d0;
        line-height: 1.5;
        text-align: center;
        opacity: 0;
        transition: all 0.4s cubic-bezier(0.34,1.56,0.64,1);
        pointer-events: none;
        box-shadow: 0 8px 32px rgba(0,0,0,0.5), 0 0 20px rgba(52,211,153,0.15);
    `;
    bubble.innerHTML = `
        <div style="font-size:10px;color:rgba(167,243,208,0.5);letter-spacing:2px;text-transform:uppercase;font-weight:700;margin-bottom:8px;">💬 Eco Guide Says</div>
        ${tip}
        <div style="position:absolute;bottom:-8px;left:50%;transform:translateX(-50%);width:0;height:0;border-left:8px solid transparent;border-right:8px solid transparent;border-top:8px solid rgba(52,211,153,0.5);"></div>
    `;

    // Insert into lb eco hero wrap
    const wrap = document.querySelector('.lb-eco-hero-wrap');
    if (wrap) {
        wrap.style.position = 'relative';
        wrap.appendChild(bubble);
        ecoGuideSpeechBubble = bubble;
        setTimeout(() => {
            bubble.style.transform = 'translateX(-50%) scale(1)';
            bubble.style.opacity = '1';
        }, 10);
        // Auto remove after 4 seconds
        setTimeout(() => {
            if (bubble.parentNode) {
                bubble.style.opacity = '0';
                bubble.style.transform = 'translateX(-50%) scale(0.8)';
                setTimeout(() => bubble.remove(), 400);
                ecoGuideSpeechBubble = null;
            }
        }, 4000);
    }

    // Bounce character
    const charCanvas = document.getElementById('eco-char-canvas');
    if (charCanvas) {
        charCanvas.style.transition = 'transform 0.3s cubic-bezier(0.34,1.56,0.64,1)';
        charCanvas.style.transform = 'scale(1.03)';
        setTimeout(() => { charCanvas.style.transform = 'scale(1)'; }, 400);
    }
}

// Also make the eco-char-canvas clickable
document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        const charCanvas = document.getElementById('eco-char-canvas');
        if (charCanvas) {
            charCanvas.style.cursor = 'pointer';
            charCanvas.addEventListener('click', showEcoGuideTip);
            charCanvas.title = 'Klik karakter untuk tips eco!';
        }
    }, 1000);
});


// ====================== ECO CHARACTER 3D SCENE ======================
let ecoCharBuilt = false;
let ecoCharSwitchFn = null;

const ECO_ACTIVITIES = [
    { label: '🚲 Bersepeda — Nol Emisi Karbon!',          btnId: 'eco-btn-0' },
    { label: '🌱 Menanam Pohon — Serap CO₂!',              btnId: 'eco-btn-1' },
    { label: '♻️ Daur Ulang Sampah — Kurangi Metana!',     btnId: 'eco-btn-2' },
];

function switchEcoChar(mode) {
    ECO_ACTIVITIES.forEach((_,i) => {
        const btn = document.getElementById('eco-btn-' + i);
        if (!btn) return;
        const active = i === mode;
        btn.style.background = active ? 'rgba(52,211,153,0.3)' : 'rgba(255,255,255,0.06)';
        btn.style.borderColor = active ? 'rgba(52,211,153,0.85)' : 'rgba(255,255,255,0.2)';
        btn.style.transform   = active ? 'scale(1.15)' : 'scale(1)';
    });
    const lbl = document.getElementById('eco-char-label');
    if (lbl) lbl.textContent = ECO_ACTIVITIES[mode].label;
    if (ecoCharSwitchFn) ecoCharSwitchFn(mode);
}

function buildEcoCharacterScene() {
    const canvas = document.getElementById('eco-char-canvas');
    if (!canvas || !window.THREE || ecoCharBuilt) return;
    ecoCharBuilt = true;

    const T = window.THREE;

    const renderer = new T.WebGLRenderer({ canvas, antialias: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = T.PCFSoftShadowMap;
    renderer.toneMapping = T.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.1;

    const scene = new T.Scene();
    scene.background = new T.Color(0x060f0a);
    scene.fog = new T.Fog(0x060f0a, 14, 26);

    const camera = new T.PerspectiveCamera(44, 1, 0.1, 60);
    camera.position.set(0, 3.8, 9.5);
    camera.lookAt(0, 1.4, 0);

    function onResize() {
        const w = canvas.clientWidth, h = canvas.clientHeight;
        if (w === 0 || h === 0) return;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    }
    onResize();

    // ─── LIGHTS ─────────────────────────────────────────────────
    scene.add(new T.AmbientLight(0x1a4530, 0.9));

    // Main spotlight (beam from top like reference image)
    const spotMain = new T.SpotLight(0xffffff, 4.5, 22, Math.PI / 6.5, 0.35, 1.2);
    spotMain.position.set(0, 11, 3.5);
    spotMain.target.position.set(0, 0.5, 0);
    spotMain.castShadow = true;
    spotMain.shadow.mapSize.set(1024, 1024);
    scene.add(spotMain, spotMain.target);

    // Teal fill light from left
    const fillTeal = new T.PointLight(0x34d399, 2.0, 14);
    fillTeal.position.set(-4.5, 3, 1);
    scene.add(fillTeal);

    // Warm accent from behind-right
    const fillWarm = new T.PointLight(0xfbbf24, 0.8, 10);
    fillWarm.position.set(4, 5, -3);
    scene.add(fillWarm);

    // Floor bounce
    const floorBounce = new T.PointLight(0x34d399, 0.5, 5);
    floorBounce.position.set(0, -0.3, 0);
    scene.add(floorBounce);

    // ─── FLOOR ──────────────────────────────────────────────────
    const floorGeo = new T.PlaneGeometry(30, 30);
    const floorMat = new T.MeshStandardMaterial({ color: 0x050c07, roughness: 0.95, metalness: 0.05 });
    const floor = new T.Mesh(floorGeo, floorMat);
    floor.rotation.x = -Math.PI / 2;
    floor.position.y = -0.5;
    floor.receiveShadow = true;
    scene.add(floor);

    // ─── PODIUM ─────────────────────────────────────────────────
    const podGeo = new T.CylinderGeometry(1.6, 1.85, 0.55, 36);
    const podMat = new T.MeshStandardMaterial({ color: 0x141414, roughness: 0.25, metalness: 0.85 });
    const podium = new T.Mesh(podGeo, podMat);
    podium.position.y = -0.23;
    podium.receiveShadow = true;
    podium.castShadow = true;
    scene.add(podium);

    // Glowing ring on top of podium
    const glowRingGeo = new T.TorusGeometry(1.6, 0.045, 8, 52);
    const glowRingMat = new T.MeshBasicMaterial({ color: 0x34d399 });
    const glowRing = new T.Mesh(glowRingGeo, glowRingMat);
    glowRing.rotation.x = Math.PI / 2;
    glowRing.position.y = 0.05;
    scene.add(glowRing);

    // Second outer ring, dimmer
    const outerRing = new T.Mesh(
        new T.TorusGeometry(1.9, 0.025, 8, 52),
        new T.MeshBasicMaterial({ color: 0x065f46, transparent: true, opacity: 0.5 })
    );
    outerRing.rotation.x = Math.PI / 2;
    outerRing.position.y = -0.2;
    scene.add(outerRing);

    // ─── FLOATING PARTICLES ─────────────────────────────────────
    const PTC = 180;
    const ptcPos = new Float32Array(PTC * 3);
    for (let i = 0; i < PTC; i++) {
        ptcPos[i*3]   = (Math.random() - 0.5) * 18;
        ptcPos[i*3+1] = Math.random() * 8 - 1;
        ptcPos[i*3+2] = (Math.random() - 0.5) * 10;
    }
    const ptcGeo = new T.BufferGeometry();
    ptcGeo.setAttribute('position', new T.BufferAttribute(ptcPos, 3));
    const ptcMat = new T.PointsMaterial({ color: 0x34d399, size: 0.055, transparent: true, opacity: 0.45, sizeAttenuation: true });
    const particles = new T.Points(ptcGeo, ptcMat);
    scene.add(particles);

    // ─── MATERIAL PALETTE ────────────────────────────────────────
    const MAT = {
        skin:   new T.MeshStandardMaterial({ color: 0xf0e6d3, roughness: 0.65 }),
        cap:    new T.MeshStandardMaterial({ color: 0x22c5b5, roughness: 0.5 }),
        body:   new T.MeshStandardMaterial({ color: 0x10b981, roughness: 0.6 }),
        scarf:  new T.MeshStandardMaterial({ color: 0xef4444, roughness: 0.8 }),
        pants:  new T.MeshStandardMaterial({ color: 0xfbbf24, roughness: 0.7 }),
        shoes:  new T.MeshStandardMaterial({ color: 0x3b82f6, roughness: 0.4, metalness: 0.25 }),
        eyes:   new T.MeshBasicMaterial({ color: 0x0f172a }),
        cheek:  new T.MeshBasicMaterial({ color: 0xfca5a5, transparent: true, opacity: 0.65 }),
        white:  new T.MeshStandardMaterial({ color: 0xfafafa, roughness: 0.9 }),
        dark:   new T.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.8 }),
        metal:  new T.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.2, metalness: 0.9 }),
        green:  new T.MeshStandardMaterial({ color: 0x22c55e, roughness: 0.7 }),
        leaf:   new T.MeshStandardMaterial({ color: 0x16a34a, roughness: 0.7 }),
        trunk:  new T.MeshStandardMaterial({ color: 0x92400e, roughness: 0.9 }),
        pot:    new T.MeshStandardMaterial({ color: 0xc2410c, roughness: 0.85 }),
        bin:    new T.MeshStandardMaterial({ color: 0x0ea5e9, roughness: 0.45, metalness: 0.35 }),
        binTop: new T.MeshStandardMaterial({ color: 0x0284c7, roughness: 0.4 }),
        eco1:   new T.MeshStandardMaterial({ color: 0x86efac, transparent: true, opacity: 0.9 }),
        eco2:   new T.MeshStandardMaterial({ color: 0xfca5a5, roughness: 0.3, metalness: 0.6 }),
        eco3:   new T.MeshStandardMaterial({ color: 0xfef9c3, roughness: 0.9 }),
        frame:  new T.MeshStandardMaterial({ color: 0x10b981, roughness: 0.35, metalness: 0.55 }),
        spokes: new T.MeshStandardMaterial({ color: 0x475569, roughness: 0.4, metalness: 0.7 }),
        pedal:  new T.MeshStandardMaterial({ color: 0xf59e0b, roughness: 0.5 }),
    };

    // ─── HELPERS ────────────────────────────────────────────────
    function mesh(geo, mat) {
        const m = new T.Mesh(geo, mat);
        m.castShadow = true; m.receiveShadow = true;
        return m;
    }
    function sphere(r, mat, x, y, z) {
        const m = mesh(new T.SphereGeometry(r, 14, 14), mat);
        m.position.set(x, y, z); return m;
    }
    function box(w, h, d, mat, x, y, z, rx=0, ry=0, rz=0) {
        const m = mesh(new T.BoxGeometry(w, h, d), mat);
        m.position.set(x, y, z); m.rotation.set(rx, ry, rz); return m;
    }
    function cyl(rt, rb, h, seg, mat, x, y, z, rx=0, ry=0, rz=0) {
        const m = mesh(new T.CylinderGeometry(rt, rb, h, seg), mat);
        m.position.set(x, y, z); m.rotation.set(rx, ry, rz); return m;
    }
    function group(...items) {
        const g = new T.Group();
        items.forEach(i => i && g.add(i));
        return g;
    }

    // ─── CHARACTER BODY (shared base) ───────────────────────────
    function buildCharBody() {
        const g = new T.Group();

        // Head
        g.add(sphere(0.40, MAT.skin,   0, 2.22, 0));
        // Hat beret
        g.add(cyl(0.44, 0.38, 0.11, 18, MAT.cap, 0, 2.50, 0));
        g.add(sphere(0.36, MAT.cap,    0, 2.65, 0));
        g.add(cyl(0.52, 0.50, 0.07, 18, MAT.cap, 0, 2.41, 0));
        // Eyes
        g.add(sphere(0.075, MAT.eyes, -0.15, 2.24, 0.35));
        g.add(sphere(0.075, MAT.eyes,  0.15, 2.24, 0.35));
        // Cheeks
        g.add(sphere(0.10, MAT.cheek, -0.26, 2.12, 0.32));
        g.add(sphere(0.10, MAT.cheek,  0.26, 2.12, 0.32));
        // Bandaid
        g.add(box(0.20, 0.065, 0.04, MAT.white, 0.19, 2.38, 0.34));
        // Scarf
        g.add(cyl(0.27, 0.25, 0.20, 14, MAT.scarf, 0, 1.82, 0));
        // Torso
        g.add(box(0.64, 0.56, 0.46, MAT.body,  0, 1.44, 0));
        // Belly dot (cute)
        g.add(sphere(0.08, MAT.white,  0, 1.38, 0.24));
        // Pants
        g.add(box(0.60, 0.30, 0.44, MAT.pants, 0, 1.12, 0));
        // Legs
        g.add(cyl(0.105, 0.105, 0.42, 8, MAT.pants, -0.19, 0.80, 0));
        g.add(cyl(0.105, 0.105, 0.42, 8, MAT.pants,  0.19, 0.80, 0));
        // Shoes
        g.add(box(0.26, 0.15, 0.32, MAT.shoes, -0.19, 0.55, 0.06));
        g.add(box(0.26, 0.15, 0.32, MAT.shoes,  0.19, 0.55, 0.06));
        // Arms
        const armL = cyl(0.09, 0.08, 0.40, 8, MAT.skin, -0.42, 1.57, 0, 0, 0, 0.4);
        const armR = cyl(0.09, 0.08, 0.40, 8, MAT.skin,  0.42, 1.57, 0, 0, 0, -0.4);
        g.add(armL, armR);
        // Hands
        g.add(sphere(0.105, MAT.skin, -0.58, 1.42, 0));
        g.add(sphere(0.105, MAT.skin,  0.58, 1.42, 0));

        return g;
    }

    // ─── PROP: BICYCLE ───────────────────────────────────────────
    function buildBike() {
        const g = new T.Group();
        const wd = { L: null, R: null }; // wheel refs for animation

        function wheel(xOffset) {
            const wg = new T.Group();
            wg.position.x = xOffset;
            // Tire
            wg.add(mesh(new T.TorusGeometry(0.44, 0.09, 10, 28), MAT.dark));
            // Rim
            wg.add(mesh(new T.TorusGeometry(0.44, 0.035, 8, 28), MAT.spokes));
            // Hub
            wg.add(sphere(0.07, MAT.metal, 0, 0, 0));
            // Spokes
            for (let i = 0; i < 7; i++) {
                const s = box(0.022, 0.86, 0.022, MAT.spokes, 0, 0, 0, 0, 0, (i/7)*Math.PI);
                wg.add(s);
            }
            wg.rotation.y = Math.PI / 2;
            return wg;
        }
        wd.L = wheel(-0.46);
        wd.R = wheel( 0.46);
        g.add(wd.L, wd.R);

        // Frame tubes
        g.add(cyl(0.045, 0.045, 0.52, 8, MAT.frame,  0.05, 0.88, 0,  0, 0,  0.18));  // top
        g.add(cyl(0.045, 0.045, 0.72, 8, MAT.frame, -0.02, 0.44, 0,  0, 0, -0.28));  // down
        g.add(cyl(0.040, 0.040, 0.52, 8, MAT.frame,  0.12, 0.66, 0));                 // seat tube
        g.add(cyl(0.035, 0.035, 0.82, 8, MAT.frame, -0.3,  0.26, 0,  0, 0, -0.5));   // chainstay
        // Handlebar stem + bar
        g.add(cyl(0.032, 0.032, 0.32, 8, MAT.metal, -0.08, 1.00, 0));
        g.add(box(0.06, 0.05, 0.58, MAT.dark, -0.08, 1.17, 0));
        g.add(sphere(0.07, MAT.dark, -0.08, 1.17, 0.30));
        g.add(sphere(0.07, MAT.dark, -0.08, 1.17, -0.30));
        // Seat
        g.add(box(0.34, 0.07, 0.14, MAT.dark, 0.12, 0.97, 0));

        // Crank arms + pedals (animated refs stored in userData)
        const crankL = cyl(0.035, 0.035, 0.28, 6, MAT.spokes, 0, 0.46, 0.18);
        const crankR = cyl(0.035, 0.035, 0.28, 6, MAT.spokes, 0, 0.46,-0.18);
        const pedalL = box(0.08, 0.055, 0.24, MAT.pedal, 0, 0.32, 0.18);
        const pedalR = box(0.08, 0.055, 0.24, MAT.pedal, 0, 0.60,-0.18);
        g.add(crankL, crankR, pedalL, pedalR);

        g.userData = { wheels: [wd.L, wd.R], crankL, crankR, pedalL, pedalR };
        return g;
    }

    // ─── PROP: TREE PLANTING ─────────────────────────────────────
    function buildTreeProp() {
        const g = new T.Group();
        // Pot
        g.add(cyl(0.30, 0.24, 0.34, 12, MAT.pot, 0, 0.17, 0));
        g.add(cyl(0.29, 0.29, 0.06, 12, new T.MeshStandardMaterial({color:0x3d1d0c,roughness:1}), 0, 0.36, 0));
        // Trunk
        g.add(cyl(0.07, 0.09, 0.75, 8, MAT.trunk, 0, 0.77, 0));
        // Leaf clusters
        g.add(sphere(0.35, MAT.leaf,  0.00, 1.30, 0));
        g.add(sphere(0.24, MAT.leaf, -0.26, 1.12, 0));
        g.add(sphere(0.24, MAT.leaf,  0.26, 1.12, 0));
        g.add(sphere(0.18, MAT.green, 0.00, 1.55, 0));
        // Sparkle orbs floating (animated)
        const sparks = [];
        for (let i = 0; i < 6; i++) {
            const a = (i / 6) * Math.PI * 2;
            const s = sphere(0.055, new T.MeshBasicMaterial({color:0xfde047}), Math.cos(a)*0.62, 1.05, Math.sin(a)*0.62);
            s.userData.phase = i;
            g.add(s); sparks.push(s);
        }
        // Trowel in hand
        g.add(cyl(0.038, 0.038, 0.38, 6, MAT.trunk, 0.68, 1.44, 0.12, 0.4, 0, 0));
        g.add(box(0.14, 0.09, 0.22, MAT.metal, 0.74, 1.65, 0.12));
        g.userData = { sparks };
        return g;
    }

    // ─── PROP: RECYCLE BIN ───────────────────────────────────────
    function buildRecycleProp() {
        const g = new T.Group();
        // Bin body
        g.add(cyl(0.40, 0.32, 0.74, 12, MAT.bin, 0, 0.37, 0));
        g.add(cyl(0.43, 0.43, 0.07, 12, MAT.binTop, 0, 0.76, 0));
        // Recycle symbol (ring on front face)
        const ringGeo = new T.TorusGeometry(0.16, 0.03, 8, 16);
        const ringM = mesh(ringGeo, new T.MeshBasicMaterial({color:0xffffff}));
        ringM.rotation.x = Math.PI / 2 - 0.12;
        ringM.position.set(0, 0.37, 0.40);
        g.add(ringM);
        // Items to throw in (animated)
        const bottle = cyl(0.065, 0.055, 0.32, 8, MAT.eco1, -0.52, 1.55, 0.08);
        const can    = cyl(0.085, 0.085, 0.24, 8, MAT.eco2, 0.50, 1.75, -0.08);
        const paper  = box(0.24, 0.025, 0.32, MAT.eco3, 0.10, 2.00, 0.18);
        g.add(bottle, can, paper);
        g.userData = { items: [bottle, can, paper] };
        return g;
    }

    // ─── ASSEMBLE SCENE ─────────────────────────────────────────
    const charGroup = new T.Group();
    const bodyGroup = buildCharBody();
    bodyGroup.position.y = 0.5;
    charGroup.add(bodyGroup);

    let activeProp = buildBike();
    activeProp.position.y = 0.5;
    charGroup.add(activeProp);

    scene.add(charGroup);
    let propType = 'bike';

    // ─── MODE SWITCH ─────────────────────────────────────────────
    function switchMode(mode) {
        charGroup.remove(activeProp);
        let next;
        if (mode === 0) { next = buildBike();        propType = 'bike'; }
        else if(mode===1){ next = buildTreeProp();   propType = 'tree'; }
        else             { next = buildRecycleProp(); propType = 'recycle'; }
        next.position.y = 0.5;
        activeProp = next;
        charGroup.add(activeProp);

        // Arm re-pose
        const armL = bodyGroup.children[17]; // index of armL
        const armR = bodyGroup.children[18];
        if (armL && armR) {
            if (mode === 0) { armL.rotation.z =  0.40; armR.rotation.z = -0.40; }
            if (mode === 1) { armL.rotation.z =  0.60; armR.rotation.z = -0.30; armL.rotation.x = 0.55; }
            if (mode === 2) { armL.rotation.z =  0.55; armR.rotation.z = -0.50; armL.rotation.x = 0; }
        }

        // Bounce entrance
        let s = 0.55; const bInt = setInterval(() => {
            s += (1 - s) * 0.22;
            charGroup.scale.setScalar(s);
            if (Math.abs(s - 1) < 0.005) { charGroup.scale.setScalar(1); clearInterval(bInt); }
        }, 16);
    }

    ecoCharSwitchFn = switchMode;

    // ─── ANIMATION LOOP ──────────────────────────────────────────
    let t = 0;
    function animate() {
        requestAnimationFrame(animate);
        t += 0.016;

        // Gentle character bob + slow pivot
        charGroup.position.y = Math.sin(t * 1.1) * 0.08;
        charGroup.rotation.y = Math.sin(t * 0.35) * 0.18;

        // Glowing ring pulse
        const p = 0.88 + 0.12 * Math.sin(t * 2.2);
        glowRing.scale.set(p, 1, p);
        glowRing.material.opacity !== undefined && (glowRing.material.opacity = 0.7 + 0.3 * p);

        // Particles drift
        const pos = ptcGeo.attributes.position.array;
        for (let i = 1; i < PTC * 3; i += 3) {
            pos[i] += 0.0035;
            if (pos[i] > 7) pos[i] = -1.2;
        }
        ptcGeo.attributes.position.needsUpdate = true;
        particles.rotation.y += 0.0006;

        // Spotlight pulse
        spotMain.intensity = 4.0 + 0.5 * Math.sin(t * 0.7);

        // ── Prop-specific animations ──────────────────────────────
        if (propType === 'bike' && activeProp.userData.wheels) {
            const spd = 2.8;
            activeProp.userData.wheels.forEach(w => { w.rotation.z += spd * 0.016; });
            activeProp.userData.crankL.rotation.z = Math.sin(t * spd) * 0.5;
            activeProp.userData.crankR.rotation.z = Math.sin(t * spd + Math.PI) * 0.5;
            activeProp.userData.pedalL.position.y = 0.32 + Math.sin(t * spd) * 0.20;
            activeProp.userData.pedalR.position.y = 0.60 + Math.sin(t * spd + Math.PI) * 0.20;
        }

        if (propType === 'tree' && activeProp.userData.sparks) {
            activeProp.userData.sparks.forEach(s => {
                s.position.y = 1.05 + 0.38 * Math.sin(t * 1.6 + s.userData.phase);
                s.rotation.y += 0.05;
                s.scale.setScalar(0.8 + 0.2 * Math.sin(t * 2 + s.userData.phase));
            });
        }

        if (propType === 'recycle' && activeProp.userData.items) {
            const [bottle, can, paper] = activeProp.userData.items;
            // arc items toward bin top
            bottle.position.x = -0.52 + 0.48 * (0.5 + 0.5 * Math.sin(t * 1.1));
            bottle.position.y = 1.55 + 0.4  * Math.abs(Math.sin(t * 1.1));
            can.position.x    =  0.50 - 0.44 * (0.5 + 0.5 * Math.sin(t * 0.95 + 1.1));
            can.position.y    = 1.75 + 0.35 * Math.abs(Math.sin(t * 0.95 + 1.1));
            paper.position.y  = 2.00 + 0.3  * Math.abs(Math.sin(t * 1.2 + 2.0));
            paper.rotation.y += 0.04;
            paper.rotation.z  = 0.2 * Math.sin(t * 1.2 + 2.0);
        }

        onResize();
        renderer.render(scene, camera);
    }
    animate();
}
// ====================== END ECO CHARACTER ======================

// ====================== MICRO-INTERACTIONS ======================
// Custom cursor
(function setupCursor() {
    const dot = document.createElement('div');
    dot.className = 'cursor-dot';
    const ring = document.createElement('div');
    ring.className = 'cursor-ring';
    document.body.appendChild(dot);
    document.body.appendChild(ring);

    let mx = 0, my = 0, rx = 0, ry = 0;
    document.addEventListener('mousemove', e => {
        mx = e.clientX; my = e.clientY;
        dot.style.left = mx + 'px';
        dot.style.top = my + 'px';
    });

    function animCursor() {
        rx += (mx - rx) * 0.12;
        ry += (my - ry) * 0.12;
        ring.style.left = rx + 'px';
        ring.style.top = ry + 'px';
        requestAnimationFrame(animCursor);
    }
    animCursor();

    document.addEventListener('mousedown', () => {
        dot.style.transform = 'translate(-50%,-50%) scale(2)';
        ring.style.transform = 'translate(-50%,-50%) scale(0.5)';
        ring.style.opacity = '0.3';
    });
    document.addEventListener('mouseup', () => {
        dot.style.transform = 'translate(-50%,-50%) scale(1)';
        ring.style.transform = 'translate(-50%,-50%) scale(1)';
        ring.style.opacity = '1';
    });

    // Hover on interactive elements
    document.addEventListener('mouseover', e => {
        if (e.target.closest('button, a, [onclick], .card')) {
            ring.style.width = '48px';
            ring.style.height = '48px';
            ring.style.borderColor = 'rgba(16,185,129,0.8)';
        }
    });
    document.addEventListener('mouseout', e => {
        if (e.target.closest('button, a, [onclick], .card')) {
            ring.style.width = '32px';
            ring.style.height = '32px';
            ring.style.borderColor = 'rgba(16,185,129,0.5)';
        }
    });

    // Hide on mobile
    if ('ontouchstart' in window) {
        dot.style.display = 'none';
        ring.style.display = 'none';
    }
})();

// Bouncy click on buttons
document.addEventListener('click', e => {
    const btn = e.target.closest('.btn-primary, .btn-outline, .sidebar-link, .card');
    if (btn) {
        btn.classList.remove('bouncy-click');
        void btn.offsetWidth;
        btn.classList.add('bouncy-click');
        btn.addEventListener('animationend', () => btn.classList.remove('bouncy-click'), { once: true });
    }
});

// Sidebar magnetic hover effect
document.querySelectorAll('.sidebar-link').forEach(link => {
    link.addEventListener('mousemove', e => {
        const rect = link.getBoundingClientRect();
        link.style.setProperty('--mx', ((e.clientX - rect.left) / rect.width * 100) + '%');
        link.style.setProperty('--my', ((e.clientY - rect.top) / rect.height * 100) + '%');
    });
});

// Init Three.js when edukasi/lb/calc page first opens
// Also init tips on dashboard and inject Spline/Lottie
const origSwitchPage = window.switchPage;
window.switchPage = function(idx) {
    origSwitchPage(idx);
    if ([1,2,4].includes(idx)) {
        setTimeout(initThreeJS, 100);
    }
    if (idx === 2) {
        setTimeout(enhanceLeaderboard, 300);
    }
    setTimeout(injectSplineViewers, 200);
};


// ====================== POINT 1: BUBBLE TRANSITION ======================
function createBubbleTransition(callback) {
    const wrap = document.createElement('div');
    wrap.className = 'bubble-transition-wrap';
    document.body.appendChild(wrap);

    const count = 32;
    const maxDelay = 1600;
    let lastBubble = null;

    for (let i = 0; i < count; i++) {
        const b = document.createElement('div');
        b.className = 'bubble-exit';

        const size   = Math.random() * 200 + 50;
        const startX = Math.random() * window.innerWidth;
        const startY = Math.random() * window.innerHeight;
        const delay  = Math.random() * maxDelay;
        const dur    = Math.random() * 1000 + 1100;

        // Each bubble gets its OWN diagonal direction via CSS vars (GPU-only transform)
        const tx = -(Math.random() * 80 + 60);  // vw, leftward
        const ty = (Math.random() - 0.4) * 120; // vh, mixed

        // ONLY transform + opacity used — no width/height/margin animation
        b.style.cssText = `
            width:${size}px;
            height:${size}px;
            left:${startX}px;
            top:${startY}px;
            animation-duration:${dur}ms;
            animation-delay:${delay}ms;
            --bx:0px; --by:0px;
            --tx:${tx}vw; --ty:${ty}vh;
        `;
        wrap.appendChild(b);
        lastBubble = { el: b, delay, dur };
    }

    // Callback fires when last bubble finishes
    const totalTime = maxDelay + 2100;
    setTimeout(() => {
        wrap.remove();
        if (callback) callback();
    }, totalTime);
}

// ====================== POINT 2: NEWS ARTICLE MODAL ======================
const newsArticles = [
    {
        img: 'https://picsum.photos/id/1036/800/400',
        tag: '🌍 Berita Iklim',
        title: 'Suhu Bumi Naik 1.5°C — Apa Dampaknya bagi Indonesia?',
        author: 'Tim Redaksi My Carbon',
        date: '23 Februari 2026',
        readTime: '4 menit baca',
        content: `<p style="margin-bottom:16px;">Laporan terbaru dari Panel Antarpemerintah tentang Perubahan Iklim (IPCC) mengungkapkan bahwa suhu rata-rata bumi telah meningkat 1.5°C dibanding era pra-industri. Angka ini dianggap sebagai ambang batas kritis dalam perjanjian iklim internasional.</p>
        <p style="margin-bottom:16px;">Bagi Indonesia, dampak kenaikan suhu ini sangat terasa: permukaan air laut di pesisir utara Jawa terus naik, fenomena cuaca ekstrem makin sering terjadi, dan produksi pertanian terancam. Kota-kota pesisir seperti Semarang dan Jakarta bagian utara sudah mengalami banjir rob yang semakin parah.</p>
        <div style="background:#f0fdf4;border-radius:16px;padding:16px;margin:16px 0;">
            <div style="font-weight:800;color:#065f46;margin-bottom:8px;">💡 Yang Bisa Kamu Lakukan:</div>
            <ul style="list-style:disc;padding-left:20px;color:#374151;font-size:14px;line-height:1.8;">
                <li>Kurangi penggunaan kendaraan bermotor</li>
                <li>Beralih ke energi terbarukan</li>
                <li>Dukung produk-produk lokal ramah lingkungan</li>
                <li>Edukasi teman dan keluarga tentang perubahan iklim</li>
            </ul>
        </div>
        <p style="color:#6b7280;font-size:13px;">Setiap aksi kecil yang kamu ambil hari ini berkontribusi pada masa depan bumi yang lebih baik. Bersama-sama kita bisa memperlambat laju perubahan iklim.</p>`
    },
    {
        img: 'https://picsum.photos/id/119/800/400',
        tag: '⚡ Energi Hijau',
        title: 'Panel Surya Kini Lebih Murah 90% dari 2010 — Revolusi Energi Terbarukan!',
        author: 'Tim Redaksi My Carbon',
        date: '22 Februari 2026',
        readTime: '3 menit baca',
        content: `<p style="margin-bottom:16px;">Harga panel surya photovoltaic (PV) telah turun hingga 90% sejak tahun 2010, menjadikannya sumber energi termurah dalam sejarah manusia di banyak wilayah di dunia. Tren ini terus berlanjut dan membuka peluang besar bagi negara-negara berkembang, termasuk Indonesia.</p>
        <p style="margin-bottom:16px;">Di Indonesia, program satu juta atap solar panel pemerintah semakin mempercepat adopsi energi surya. Beberapa sekolah di Jawa Timur sudah menggunakan panel surya untuk memenuhi kebutuhan listrik mereka, dan hasilnya sangat signifikan.</p>
        <div style="background:#eff6ff;border-radius:16px;padding:16px;margin:16px 0;">
            <div style="font-weight:800;color:#1e40af;margin-bottom:8px;">📊 Fakta Menarik:</div>
            <ul style="list-style:disc;padding-left:20px;color:#374151;font-size:14px;line-height:1.8;">
                <li>1 panel surya 100W menghasilkan ~150 kWh/tahun</li>
                <li>Hemat emisi hingga 93% dibanding listrik PLN</li>
                <li>Payback period: rata-rata 4-6 tahun di Indonesia</li>
                <li>Masa pakai panel surya: 25-30 tahun</li>
            </ul>
        </div>`
    },
    {
        img: 'https://picsum.photos/id/883/800/400',
        tag: '🚴 Transportasi',
        title: 'Bike-to-School: Gerakan Sekolah Hijau SMK 3 Berhasil Hemat 500 kg CO₂!',
        author: 'Redaksi My Carbon Tracker',
        date: '20 Februari 2026',
        readTime: '2 menit baca',
        content: `<p style="margin-bottom:16px;">Program Bike-to-School yang diinisiasi oleh siswa X RPL 2 SMK Negeri 3 Jember berhasil mengumpulkan partisipasi lebih dari 150 siswa dalam satu bulan. Hasilnya mencengangkan: total penghematan emisi karbon mencapai 500 kg CO₂ — setara dengan menanam 22 pohon!</p>
        <p style="margin-bottom:16px;">Program ini tidak hanya berdampak pada lingkungan, tapi juga meningkatkan kesehatan siswa dan semangat belajar. Beberapa siswa melaporkan bahwa mereka merasa lebih segar dan lebih fokus setelah bersepeda ke sekolah.</p>
        <div style="background:#fef3c7;border-radius:16px;padding:16px;margin:16px 0;">
            <div style="font-weight:800;color:#92400e;margin-bottom:8px;">🎯 Target Bulan Depan:</div>
            <p style="color:#374151;font-size:14px;line-height:1.8;">Bergabunglah dengan 200 peserta dan targetkan penghematan 1 ton CO₂! Setiap kilometer yang kamu tempuh dengan sepeda berarti 0.21 kg CO₂ yang tidak terbuang ke atmosfer.</p>
        </div>`
    },
    {
        img: 'https://picsum.photos/id/1074/800/400',
        tag: '♻️ Zero Waste',
        title: 'Jember Targetkan Zero Waste 2027: Sekolah Jadi Ujung Tombak!',
        author: 'Tim Redaksi My Carbon',
        date: '18 Februari 2026',
        readTime: '3 menit baca',
        content: `<p style="margin-bottom:16px;">Pemerintah Kabupaten Jember resmi meluncurkan program Zero Waste 2027 dengan menjadikan sekolah-sekolah sebagai ujung tombak gerakan. Program ini melibatkan lebih dari 200 sekolah, termasuk SMK Negeri 3 Jember yang telah memiliki sistem pemilahan sampah tiga kategori.</p>
        <p style="margin-bottom:16px;">Bank sampah sekolah yang sudah berjalan sejak 2024 kini menjadi model percontohan nasional. Setiap minggu, rata-rata 50 kg plastik berhasil dikumpulkan dan dijual ke pengepul, menghasilkan pendapatan tambahan untuk kas sekolah sekaligus mengurangi beban TPA.</p>
        <div style="background:#f0fdf4;border-radius:16px;padding:16px;margin:16px 0;">
            <div style="font-weight:800;color:#065f46;margin-bottom:8px;">🌱 Cara Berpartisipasi:</div>
            <ul style="list-style:disc;padding-left:20px;color:#374151;font-size:14px;line-height:1.8;">
                <li>Bawa tumbler dan hindari kemasan plastik sekali pakai</li>
                <li>Setor sampah plastik ke bank sampah sekolah</li>
                <li>Komposter di rumah untuk sampah organik</li>
                <li>Ajak keluarga ikut program pilah sampah</li>
            </ul>
        </div>`
    }
];

function openNewsModal(idx) {
    const n = newsArticles[idx] || newsArticles[0];
    const overlay = document.createElement('div');
    overlay.className = 'news-modal-overlay';
    overlay.id = 'news-modal';

    overlay.innerHTML = `
        <div class="news-modal-box">
            <button class="news-modal-close" onclick="closeNewsModal()">✕</button>
            <img src="${n.img}" alt="${n.title}" class="news-modal-hero" onerror="this.style.display='none'">
            <div class="news-modal-body">
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="badge badge-green text-xs">${n.tag}</span>
                    <span class="text-xs text-slate-400">${n.date}</span>
                    <span class="text-xs text-slate-400">•</span>
                    <span class="text-xs text-slate-400">⏱ ${n.readTime}</span>
                </div>
                <h1 style="font-family:'Space Grotesk',sans-serif;font-size:1.4rem;font-weight:800;color:#1e293b;line-height:1.3;margin-bottom:12px;">${n.title}</h1>
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:24px;padding-bottom:20px;border-bottom:1px solid #e2e8f0;">
                    <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#10b981,#34d399);display:flex;align-items:center;justify-content:center;font-size:14px;">🌿</div>
                    <div>
                        <div style="font-size:13px;font-weight:700;color:#1e293b;">${n.author}</div>
                        <div style="font-size:11px;color:#94a3b8;">My Carbon Tracker Team</div>
                    </div>
                </div>
                <div style="font-size:14px;color:#374151;line-height:1.8;">${n.content}</div>
                <div style="margin-top:28px;padding-top:20px;border-top:1px solid #e2e8f0;display:flex;gap:12px;justify-content:center;">
                    <button onclick="closeNewsModal();showShareModal()" class="btn-primary text-sm py-2.5 px-5">
                        <i class="fa-solid fa-share-nodes"></i> Bagikan Artikel
                    </button>
                    <button onclick="closeNewsModal()" class="btn-outline text-sm py-2.5 px-5">
                        Tutup
                    </button>
                </div>
            </div>
        </div>`;

    overlay.addEventListener('click', e => { if (e.target === overlay) closeNewsModal(); });
    document.body.appendChild(overlay);
}

function closeNewsModal() {
    const modal = document.getElementById('news-modal');
    if (modal) {
        modal.style.opacity = '0';
        modal.style.transition = 'opacity 0.3s ease';
        setTimeout(() => modal.remove(), 300);
    }
}

// ====================== POINT 5: REFERRAL CODE FUNCTIONS ======================
// Generate referral code from name
function generateReferralCode(name) {
    const parts = name.split(' ');
    const first = (parts[0] || 'USER').substring(0, 4).toUpperCase();
    const year = new Date().getFullYear();
    return first + '-' + year;
}

function copyReferralCode() {
    const code = document.getElementById('my-referral-code')?.textContent || 'AVNI-2026';
    navigator.clipboard.writeText(code).then(() => {
        showToast('📋 Kode "' + code + '" berhasil disalin!');
    }).catch(() => {
        showToast('📋 Kode: ' + code + ' (salin manual)');
    });
}

function shareReferralCode() {
    const code = document.getElementById('my-referral-code')?.textContent || 'AVNI-2026';
    showShareModal(`🌍 Bergabunglah denganku di My Carbon Tracker SMK 3 Jember!\nGunakan kode undanganku: ${code}\nMari bersama kurangi jejak karbon kita! 🌱 #GayaHidupHijau #SMK3Jember`);
}

// Mock referral database
const mockReferralDB = {
    'RIZAL-2026': 'Rizal F.',
    'SINTA-2026': 'Sinta A.',
    'ALDI-2026': 'Aldi P.',
    'DEWI-2026': 'Dewi R.',
    'BUDI-2026': 'Budi S.',
};

function applyReferralCode() {
    const input = document.getElementById('enter-referral-input');
    const code = input?.value?.trim().toUpperCase();
    if (!code) {
        showToast('⚠️ Masukkan kode referral terlebih dahulu!', '#f59e0b');
        return;
    }
    const myCode = document.getElementById('my-referral-code')?.textContent;
    if (code === myCode) {
        showToast('❌ Kamu tidak bisa menggunakan kode milikmu sendiri!', '#ef4444');
        return;
    }
    const owner = mockReferralDB[code];
    if (owner) {
        showToast('🎉 Berhasil terhubung dengan ' + owner + '! +10 poin bonus!', '#059669');
        if (input) input.value = '';
        // Add to friends list
        const list = document.getElementById('referral-friends-list');
        if (list) {
            const letter = owner[0].toUpperCase();
            const newFriend = document.createElement('div');
            newFriend.className = 'flex items-center gap-3 bg-green-50 rounded-xl p-3';
            newFriend.innerHTML = `<div class="w-8 h-8 rounded-xl bg-green-200 flex items-center justify-center text-sm font-bold text-green-700">${letter}</div><div class="flex-1"><div class="text-sm font-semibold">${owner}</div><div class="text-xs text-slate-400">Baru saja terhubung</div></div><span class="badge badge-green text-xs">+10 poin</span>`;
            list.prepend(newFriend);
        }
        // Update progress
        const bar = document.getElementById('referral-progress-bar');
        if (bar) bar.style.width = Math.min(parseInt(bar.style.width || '0') + 20, 100) + '%';
    } else {
        showToast('❌ Kode referral tidak ditemukan!', '#ef4444');
    }
}

// ====================== POINT 7 & 1: LOGIN + ONBOARDING FLOW ======================
// initLoginParticles removed - login page is in login.php

// doLogin tidak digunakan di carbon.php — login ada di login.php
// Fungsi ini disisakan untuk backward compatibility demo
function doLogin() {
    showToast('⚠️ Silakan login melalui halaman login.php', '#f59e0b');
}

function showOnboarding() {
    const ob = document.getElementById('onboarding-screen');
    if (!ob) return;
    ob.style.display = 'flex';
    ob.style.opacity = '0';
    ob.style.transition = 'opacity 0.6s ease';
    setTimeout(() => { ob.style.opacity = '1'; }, 50);
}

let onboardAnswers = {};
function selectOnboardAnswer(btn, step) {
    // Deselect siblings
    btn.parentElement.querySelectorAll('.onboard-option').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
    onboardAnswers[step] = btn.textContent.trim();
}

function goOnboardStep(stepNum) {
    const current = document.getElementById('onboard-step-' + (stepNum - 1));
    const next = document.getElementById('onboard-step-' + stepNum);
    if (!next) return;

    // Update dots
    for (let i = 0; i <= 2; i++) {
        const dot = document.getElementById('odot-' + i);
        if (dot) dot.classList.toggle('active', i === stepNum);
    }

    // Animate out current
    if (current) {
        current.classList.add('fade-out');
        current.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
        current.style.opacity = '0';
        current.style.transform = 'translateX(-30px)';
        setTimeout(() => {
            current.style.display = 'none';
            next.style.display = 'block';
            next.style.opacity = '0';
            next.style.transform = 'translateX(30px)';
            next.style.transition = 'opacity 0.5s cubic-bezier(0.34,1.2,0.64,1), transform 0.5s cubic-bezier(0.34,1.2,0.64,1)';
            setTimeout(() => {
                next.style.opacity = '1';
                next.style.transform = 'translateX(0)';
            }, 30);
        }, 350);
    }
}

function validateReferralInput() {
    const val = document.getElementById('onboard-referral')?.value?.trim().toUpperCase();
    const msg = document.getElementById('onboard-referral-msg');
    if (!val || val.length < 3) { if (msg) msg.textContent = ''; return; }
    const owner = mockReferralDB[val];
    if (owner) {
        if (msg) { msg.textContent = '✅ Terhubung dengan ' + owner + '!'; msg.style.color = '#34d399'; }
    } else {
        if (msg) { msg.textContent = 'Kode tidak ditemukan'; msg.style.color = '#fca5a5'; }
    }
}

// Auto validate referral as user types
document.addEventListener('DOMContentLoaded', () => {
    const refInput = document.getElementById('onboard-referral');
    if (refInput) refInput.addEventListener('input', validateReferralInput);
});

function finishOnboarding() {
    const refCode = document.getElementById('onboard-referral')?.value?.trim().toUpperCase();
    const ob = document.getElementById('onboarding-screen');

    // Check referral
    if (refCode && mockReferralDB[refCode]) {
        showToast('🎉 Terhubung dengan ' + mockReferralDB[refCode] + '!', '#059669');
    }

    // Bubble transition exit
    createBubbleTransition(() => {
        ob.style.display = 'none';
        // Show loading screen and start it
        const ls = document.getElementById('loading-screen');
        ls.style.display = 'flex';
        ls.style.opacity = '0';
        ls.style.transition = 'opacity 0.4s ease';
        setTimeout(() => { ls.style.opacity = '1'; startLoader(); }, 50);
    });
    ob.style.transition = 'opacity 0.5s ease';
    ob.style.opacity = '0';
}

// ====================== POINT 4: LEADERBOARD ANIMATION INTERACTIVITY ======================
// Already handled by the eco-char canvas + switchEcoChar
// Add hover info tooltips to leaderboard rows
function enhanceLeaderboard() {
    const rows = document.querySelectorAll('#lb-table tr');
    rows.forEach((row, i) => {
        row.style.cursor = 'pointer';
        row.addEventListener('click', () => {
            const rank = i + 1;
            const kelas = lbData[i]?.kelas || '';
            const total = lbData[i]?.total || 0;
            showToast(`📊 ${kelas}: ${total} kg CO₂ — Peringkat #${rank}`);
        });
    });
}

// ====================== LOGOUT FUNCTION ======================
function doLogout() {
    if (!confirm('Yakin ingin keluar dari My Carbon Tracker?')) return;
    sessionStorage.removeItem('loggedInUser');
    sessionStorage.removeItem('loginTime');
    // Fade out + redirect to login.php
    const app = document.getElementById('app-wrapper');
    app.style.transition = 'opacity 0.7s ease';
    app.style.opacity = '0';
    setTimeout(() => {
        // Redirect ke login.php setelah logout
        window.location.href = 'login.php';
    }, 700);
}

// ====================== CLOSE MODALS ON CLICK OUTSIDE ======================
document.addEventListener('click', e => {
    if (!document.getElementById('notif-dropdown')?.classList.contains('hidden') &&
        !e.target.closest('#notif-dropdown') && !e.target.closest('[onclick="showNotifDropdown()"]')) {
        document.getElementById('notif-dropdown').classList.add('hidden');
    }
});
</script>
</body>
</html>