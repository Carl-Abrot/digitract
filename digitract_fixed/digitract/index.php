<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digitract – Instructor Scheduling & Performance Monitoring</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Figtree:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --ink:    #080d1c;
            --navy:   #0d1b3e;
            --blue:   #1e4db7;
            --accent: #3b82f6;
            --sky:    #60a5fa;
            --gold:   #f59e0b;
            --amber:  #fbbf24;
            --white:  #ffffff;
            --muted:  #64748b;
        }
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Figtree', sans-serif;
            background: var(--ink);
            color: var(--white);
            overflow-x: hidden;
        }

        /* grid */
        .grid-bg {
            position: fixed; inset: 0; z-index: 0;
            background-image:
                linear-gradient(rgba(59,130,246,.055) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59,130,246,.055) 1px, transparent 1px);
            background-size: 54px 54px;
        }

        /* blobs */
        .blob { position: fixed; border-radius: 50%; filter: blur(110px); pointer-events: none; z-index: 0; }
        .b1 { width: 620px; height: 620px; background: #1e4db7; top: -200px; left: -180px; opacity: .28; animation: b1 22s ease-in-out infinite alternate; }
        .b2 { width: 480px; height: 480px; background: #2563eb; bottom: -120px; right: -120px; opacity: .2; animation: b2 28s ease-in-out infinite alternate; }
        .b3 { width: 320px; height: 320px; background: #f59e0b; top: 45%; left: 52%; opacity: .07; }
        @keyframes b1 { to { transform: translate(70px, 90px) scale(1.08); } }
        @keyframes b2 { to { transform: translate(-60px, -50px) scale(.92); } }

        /* ── NAV ── */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 500;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 52px; height: 66px;
            background: rgba(8,13,28,.75);
            backdrop-filter: blur(22px);
            border-bottom: 1px solid rgba(255,255,255,.07);
            transition: background .3s, box-shadow .3s;
        }
        nav.scrolled { background: rgba(8,13,28,.97); box-shadow: 0 4px 32px rgba(0,0,0,.45); }

        .logo { display:flex; align-items:center; gap:11px; text-decoration:none; color:inherit; }
        .logo-mark {
            width:38px; height:38px; border-radius:10px;
            background: linear-gradient(135deg, var(--accent), var(--gold));
            display:flex; align-items:center; justify-content:center;
            font-size:17px; box-shadow: 0 4px 16px rgba(59,130,246,.4);
        }
        .logo-text { font-family:'Syne',sans-serif; font-size:20px; font-weight:800; letter-spacing:-.4px; }
        .logo-text em { color:var(--gold); font-style:normal; }

        .nav-links { display:flex; gap:2px; }
        .nl { padding:7px 15px; border-radius:8px; font-size:14px; font-weight:500; color:rgba(255,255,255,.6); text-decoration:none; transition:all .2s; }
        .nl:hover { color:#fff; background:rgba(255,255,255,.07); }

        .nav-actions { display:flex; gap:8px; align-items:center; }
        .nbtn {
            padding:8px 20px; border-radius:9px;
            font-family:'Figtree',sans-serif; font-size:14px; font-weight:600;
            cursor:pointer; transition:all .2s; border:none;
            display:inline-flex; align-items:center; gap:7px; text-decoration:none;
        }
        .nbtn-ghost { background:transparent; color:rgba(255,255,255,.75); border:1.5px solid rgba(255,255,255,.2); }
        .nbtn-ghost:hover { background:rgba(255,255,255,.08); color:#fff; border-color:rgba(255,255,255,.4); }
        .nbtn-solid { background:linear-gradient(135deg,var(--accent),#1d44b8); color:#fff; box-shadow:0 4px 18px rgba(59,130,246,.35); border:none; }
        .nbtn-solid:hover { transform:translateY(-1px); box-shadow:0 7px 24px rgba(59,130,246,.5); color:#fff; }
        .nbtn-admin { background:transparent; color:var(--amber); border:1.5px solid rgba(245,158,11,.3); }
        .nbtn-admin:hover { background:rgba(245,158,11,.08); border-color:rgba(245,158,11,.6); }

        /* ── HERO ── */
        .hero {
            position:relative; z-index:10;
            min-height:100vh; display:flex; flex-direction:column;
            align-items:center; justify-content:center;
            text-align:center; padding:120px 24px 80px;
        }
        .pill {
            display:inline-flex; align-items:center; gap:8px;
            background:rgba(59,130,246,.1); border:1px solid rgba(59,130,246,.3);
            border-radius:100px; padding:7px 18px;
            font-size:12px; font-weight:600; color:var(--sky);
            letter-spacing:.6px; text-transform:uppercase; margin-bottom:30px;
            animation: fu .7s ease both;
        }
        .pill .dot { width:6px; height:6px; border-radius:50%; background:var(--sky); animation:pulse 2s infinite; }
        @keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.3;transform:scale(.6)} }

        h1 {
            font-family:'Syne',sans-serif;
            font-size:clamp(42px,7vw,86px); font-weight:800;
            line-height:1.03; letter-spacing:-2px; max-width:880px;
            margin-bottom:22px; animation:fu .7s .1s ease both;
        }
        h1 .gold { color:var(--gold); }
        .sub {
            font-size:clamp(15px,2vw,18px); color:rgba(255,255,255,.52);
            max-width:500px; line-height:1.72; margin-bottom:44px;
            animation:fu .7s .2s ease both;
        }
        .hero-cta { display:flex; gap:14px; flex-wrap:wrap; justify-content:center; animation:fu .7s .3s ease both; }
        .hbtn {
            padding:14px 34px; border-radius:12px;
            font-family:'Figtree',sans-serif; font-size:16px; font-weight:700;
            cursor:pointer; text-decoration:none; transition:all .25s; border:none;
            display:inline-flex; align-items:center; gap:10px;
        }
        .hbtn-p { background:linear-gradient(135deg,var(--accent),#1d44b8); color:#fff; box-shadow:0 8px 30px rgba(59,130,246,.4); }
        .hbtn-p:hover { transform:translateY(-3px); box-shadow:0 14px 42px rgba(59,130,246,.55); color:#fff; }
        .hbtn-s { background:rgba(255,255,255,.07); color:rgba(255,255,255,.82); border:1.5px solid rgba(255,255,255,.18); }
        .hbtn-s:hover { background:rgba(255,255,255,.13); color:#fff; transform:translateY(-2px); }

        .scroll-hint {
            position:absolute; bottom:36px; left:50%; transform:translateX(-50%);
            display:flex; flex-direction:column; align-items:center; gap:7px;
            color:rgba(255,255,255,.28); font-size:11px; letter-spacing:1px; text-transform:uppercase;
            animation:fu .7s .9s ease both;
        }
        .scroll-hint i { animation:bonce 2s infinite; }
        @keyframes bonce { 0%,100%{transform:translateY(0)} 50%{transform:translateY(6px)} }

        /* ── FEATURES ── */
        .features { position:relative; z-index:10; padding:100px 52px; }
        .feat-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:22px; max-width:1080px; margin:60px auto 0; }
        .feat-card {
            background:rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.08);
            border-radius:20px; padding:30px; transition:all .3s; position:relative; overflow:hidden;
        }
        .feat-card::before { content:''; position:absolute; top:0; left:0; right:0; height:2px; background:linear-gradient(90deg,transparent,var(--accent),transparent); opacity:0; transition:opacity .3s; }
        .feat-card:hover { background:rgba(59,130,246,.07); border-color:rgba(59,130,246,.28); transform:translateY(-4px); }
        .feat-card:hover::before { opacity:1; }
        .feat-icon { width:50px; height:50px; border-radius:13px; display:flex; align-items:center; justify-content:center; font-size:20px; margin-bottom:18px; }
        .feat-card h3 { font-family:'Syne',sans-serif; font-size:16px; font-weight:700; margin-bottom:9px; }
        .feat-card p { font-size:14px; color:rgba(255,255,255,.48); line-height:1.62; }
        .section-eyebrow { font-size:11px; font-weight:700; letter-spacing:2.5px; text-transform:uppercase; color:var(--sky); margin-bottom:14px; }
        .section-heading { font-family:'Syne',sans-serif; font-size:clamp(28px,4vw,44px); font-weight:800; letter-spacing:-1px; }
        .section-heading span { color:var(--gold); }

        /* ── FOOTER ── */
        footer { position:relative; z-index:10; text-align:center; padding:30px 24px; border-top:1px solid rgba(255,255,255,.06); font-size:13px; color:rgba(255,255,255,.28); }
        footer strong { color:var(--gold); font-weight:600; }

        /* ══════════════ MODALS ══════════════ */
        .overlay {
            display:none; position:fixed; inset:0; z-index:2000;
            background:rgba(4,8,20,.88); backdrop-filter:blur(14px);
            align-items:center; justify-content:center; padding:16px;
        }
        .overlay.on { display:flex; animation:oin .25s ease; }
        @keyframes oin { from{opacity:0} to{opacity:1} }

        .modal {
            background:#0c1426; border:1px solid rgba(255,255,255,.1);
            border-radius:24px; width:100%; max-width:460px;
            padding:42px 38px; position:relative;
            animation:min .32s cubic-bezier(.34,1.56,.64,1);
            box-shadow:0 32px 90px rgba(0,0,0,.7), 0 0 0 1px rgba(59,130,246,.1);
            max-height:90vh; overflow-y:auto;
        }
        @keyframes min { from{opacity:0;transform:translateY(28px) scale(.96)} to{opacity:1;transform:none} }

        .modal-x {
            position:absolute; top:16px; right:16px;
            width:30px; height:30px; border-radius:50%;
            background:rgba(255,255,255,.07); border:none; color:rgba(255,255,255,.45);
            cursor:pointer; font-size:13px; display:flex; align-items:center; justify-content:center;
            transition:all .2s;
        }
        .modal-x:hover { background:rgba(255,255,255,.14); color:#fff; }

        .mico { width:62px; height:62px; border-radius:18px; display:flex; align-items:center; justify-content:center; font-size:27px; margin:0 auto 20px; }
        .mtitle { font-family:'Syne',sans-serif; font-size:23px; font-weight:800; text-align:center; color:#fff; margin-bottom:5px; }
        .msub { text-align:center; font-size:14px; color:rgba(255,255,255,.42); margin-bottom:28px; }

        /* modal tabs */
        .mtabs { display:flex; background:rgba(255,255,255,.05); border-radius:10px; padding:4px; margin-bottom:26px; }
        .mtab { flex:1; padding:9px; border-radius:7px; font-size:13px; font-weight:600; cursor:pointer; border:none; background:transparent; color:rgba(255,255,255,.45); transition:all .2s; font-family:'Figtree',sans-serif; }
        .mtab.on { background:#fff; color:#0c1426; box-shadow:0 2px 10px rgba(0,0,0,.2); }

        /* fields */
        .fg { margin-bottom:16px; }
        .flabel { display:block; font-size:11.5px; font-weight:700; color:rgba(255,255,255,.55); margin-bottom:6px; letter-spacing:.4px; text-transform:uppercase; }
        .fwrap { position:relative; }
        .fico { position:absolute; left:13px; top:50%; transform:translateY(-50%); color:rgba(255,255,255,.28); font-size:13px; pointer-events:none; }
        .finput {
            width:100%; padding:11px 13px 11px 38px;
            background:rgba(255,255,255,.06); border:1.5px solid rgba(255,255,255,.1);
            border-radius:10px; color:#fff; font-size:15px; font-family:'Figtree',sans-serif;
            transition:all .2s;
        }
        .finput::placeholder { color:rgba(255,255,255,.22); }
        .finput:focus { outline:none; border-color:var(--accent); background:rgba(59,130,246,.07); box-shadow:0 0 0 3px rgba(59,130,246,.14); }
        .ftoggle { position:absolute; right:12px; top:50%; transform:translateY(-50%); cursor:pointer; color:rgba(255,255,255,.28); font-size:13px; transition:color .2s; }
        .ftoggle:hover { color:rgba(255,255,255,.65); }

        /* submit btn */
        .msub-btn { width:100%; padding:13px; border:none; border-radius:11px; font-family:'Syne',sans-serif; font-size:16px; font-weight:700; cursor:pointer; transition:all .22s; display:flex; align-items:center; justify-content:center; gap:9px; margin-top:4px; }
        .msub-inst { background:linear-gradient(135deg,var(--accent),#1d44b8); color:#fff; box-shadow:0 6px 22px rgba(59,130,246,.35); }
        .msub-inst:hover { transform:translateY(-2px); box-shadow:0 10px 30px rgba(59,130,246,.5); }
        .msub-stu { background:linear-gradient(135deg,var(--gold),#d97706); color:#0a0f1e; box-shadow:0 6px 22px rgba(245,158,11,.3); }
        .msub-stu:hover { transform:translateY(-2px); box-shadow:0 10px 30px rgba(245,158,11,.45); }

        /* alert */
        .malert { padding:11px 13px; border-radius:9px; font-size:13px; margin-bottom:16px; display:none; align-items:flex-start; gap:9px; }
        .malert.on { display:flex; animation:fu .25s ease; }
        .malert.err { background:rgba(239,68,68,.1); border:1px solid rgba(239,68,68,.28); color:#fca5a5; }
        .malert.suc { background:rgba(16,185,129,.1); border:1px solid rgba(16,185,129,.28); color:#6ee7b7; }
        .malert.inf { background:rgba(59,130,246,.1); border:1px solid rgba(59,130,246,.28); color:#93c5fd; }

        /* OTP */
        .otp-row { display:flex; gap:10px; justify-content:center; margin-bottom:6px; }
        .obox {
            width:50px; height:56px; border-radius:11px;
            background:rgba(255,255,255,.06); border:1.5px solid rgba(255,255,255,.1);
            color:#fff; font-size:22px; font-weight:800; text-align:center;
            font-family:'Syne',sans-serif; transition:all .2s;
        }
        .obox:focus { outline:none; border-color:var(--gold); background:rgba(245,158,11,.07); box-shadow:0 0 0 3px rgba(245,158,11,.14); }
        .otp-hint { text-align:center; font-size:12px; color:rgba(255,255,255,.33); margin-bottom:20px; }
        .otp-hint a { color:var(--sky); cursor:pointer; text-decoration:none; }
        .otp-hint a:hover { color:#fff; }

        /* step dots */
        .sdots { display:flex; gap:6px; justify-content:center; margin-bottom:22px; }
        .sdot { width:8px; height:8px; border-radius:50%; background:rgba(255,255,255,.15); transition:all .3s; }
        .sdot.on { background:var(--gold); width:24px; border-radius:4px; }

        .mfooter { text-align:center; font-size:13px; color:rgba(255,255,255,.38); margin-top:16px; }
        .mfooter a { color:var(--sky); text-decoration:none; font-weight:600; }
        .mfooter a:hover { color:#fff; }

        /* info note */
        .note { background:rgba(59,130,246,.08); border:1px solid rgba(59,130,246,.2); border-radius:9px; padding:10px 13px; font-size:12.5px; color:rgba(255,255,255,.5); margin-bottom:16px; display:flex; gap:9px; }
        .note i { color:var(--sky); margin-top:1px; flex-shrink:0; }

        @keyframes fu { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:none} }

        /* responsive */
        @media (max-width: 768px) {
            nav { padding: 0 18px; }
            .nav-links { display: none; }
            .features { padding: 70px 20px; }
            .modal { padding: 30px 22px; }
            #about > div { grid-template-columns: 1fr !important; gap: 36px; }
            #about, #contact { padding: 70px 20px !important; }
        }
        @media (max-width: 420px) {
            .obox { width: 42px; height: 48px; font-size: 18px; }
        }
    </style>
</head>
<body>

<div class="grid-bg"></div>
<div class="blob b1"></div>
<div class="blob b2"></div>
<div class="blob b3"></div>

<?php
// Pass PHP session flash to JS
$flash_err = $_SESSION['flash_error'] ?? null;
$flash_suc = $_SESSION['flash_success'] ?? null;
$open_modal = $_SESSION['open_modal'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_success'], $_SESSION['open_modal']);
?>

<!-- ═══ NAVBAR ═══ -->
<nav id="nav">
    <a href="index.php" class="logo">
        <div class="logo-mark">🚗</div>
        <span class="logo-text">Digi<em>tract</em></span>
    </a>
    <div class="nav-links">
        <a href="#home" class="nl">Home</a>
        <a href="#about" class="nl">About</a>
        <a href="#services" class="nl">Services</a>
        <a href="#contact" class="nl">Contact</a>
    </div>
    <div class="nav-actions">
        <button class="nbtn nbtn-ghost" onclick="openM('instModal')">
            <i class="fas fa-chalkboard-user"></i> Instructor
        </button>
        <button class="nbtn nbtn-solid" onclick="openM('stuModal')">
            <i class="fas fa-user-graduate"></i> Student
        </button>
        <a href="admin/admin_login.php" class="nbtn nbtn-admin" title="Admin Access">
            <i class="fas fa-shield-halved"></i>
        </a>
    </div>
</nav>

<!-- ═══ HERO ═══ -->
<section class="hero" id="home">
    <div class="pill"><div class="dot"></div> Driving School Management Platform</div>
    <h1>Schedule Smarter.<br><span class="gold">Perform Better.</span></h1>
    <p class="sub">Digitract connects instructors, students, and administrators in one intelligent platform for modern driving schools.</p>
    <div class="hero-cta">
        <button class="hbtn hbtn-p" onclick="openM('stuModal')"><i class="fas fa-calendar-check"></i> Book a Lesson</button>
        <button class="hbtn hbtn-s" onclick="openM('instModal')"><i class="fas fa-chalkboard-user"></i> Instructor Portal</button>
    </div>
    <div class="scroll-hint"><span>Scroll</span><i class="fas fa-chevron-down"></i></div>
</section>

<!-- ═══ FEATURES / SERVICES ═══ -->
<section class="features" id="services">
    <div style="max-width:1080px;margin:0 auto;text-align:center;">
        <p class="section-eyebrow">What Digitract Does</p>
        <h2 class="section-heading">Everything your school needs<br>to <span>run smoothly</span></h2>
        <div class="feat-grid">
            <div class="feat-card">
                <div class="feat-icon" style="background:rgba(59,130,246,.14);">📅</div>
                <h3>Smart Scheduling</h3>
                <p>Balance instructor workloads automatically and eliminate conflicts before they happen.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon" style="background:rgba(16,185,129,.14);">📊</div>
                <h3>Performance Monitoring</h3>
                <p>Real-time KPIs, student pass rates, and lesson completion dashboards for admins.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon" style="background:rgba(245,158,11,.14);">🏆</div>
                <h3>Compliance Tracking</h3>
                <p>Never miss a license renewal. Automated alerts keep instructors always compliant.</p>
            </div>
            <div class="feat-card">
                <div class="feat-icon" style="background:rgba(139,92,246,.14);">💬</div>
                <h3>Student Feedback</h3>
                <p>Collect, analyze, and act on lesson feedback to continuously improve quality.</p>
            </div>
        </div>
    </div>
</section>

<!-- ═══ ABOUT ═══ -->
<section id="about" style="position:relative;z-index:10;padding:100px 52px;">
    <div style="max-width:1080px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;">
        <div>
            <p class="section-eyebrow">About Digitract</p>
            <h2 class="section-heading" style="margin-bottom:20px;">Built for modern<br><span>driving schools</span></h2>
            <p style="color:rgba(255,255,255,.55);line-height:1.8;margin-bottom:18px;">Digitract is a comprehensive instructor scheduling and performance monitoring platform designed specifically for driving schools in the Philippines. We bridge the gap between administrators, instructors, and students.</p>
            <p style="color:rgba(255,255,255,.55);line-height:1.8;margin-bottom:30px;">Our platform automates the tedious parts of running a driving school — from scheduling sessions to tracking LTO compliance — so you can focus on what matters: teaching safe driving.</p>
            <div style="display:flex;gap:32px;flex-wrap:wrap;">
                <div style="text-align:center;">
                    <div style="font-family:'Syne',sans-serif;font-size:32px;font-weight:800;color:var(--gold);">500+</div>
                    <div style="font-size:13px;color:rgba(255,255,255,.45);">Students Enrolled</div>
                </div>
                <div style="text-align:center;">
                    <div style="font-family:'Syne',sans-serif;font-size:32px;font-weight:800;color:var(--accent);">50+</div>
                    <div style="font-size:13px;color:rgba(255,255,255,.45);">Instructors</div>
                </div>
                <div style="text-align:center;">
                    <div style="font-family:'Syne',sans-serif;font-size:32px;font-weight:800;color:#6ee7b7;">98%</div>
                    <div style="font-size:13px;color:rgba(255,255,255,.45);">Pass Rate</div>
                </div>
            </div>
        </div>
        <div style="display:grid;gap:16px;">
            <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:22px;display:flex;gap:16px;align-items:flex-start;">
                <div style="font-size:24px;">🎯</div>
                <div>
                    <div style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:6px;">Our Mission</div>
                    <div style="font-size:14px;color:rgba(255,255,255,.48);line-height:1.6;">Empower driving schools with intelligent tools that improve instructor efficiency and student outcomes.</div>
                </div>
            </div>
            <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:22px;display:flex;gap:16px;align-items:flex-start;">
                <div style="font-size:24px;">🔒</div>
                <div>
                    <div style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:6px;">Security First</div>
                    <div style="font-size:14px;color:rgba(255,255,255,.48);line-height:1.6;">Role-based access, OTP verification, and encrypted credentials protect every account on the platform.</div>
                </div>
            </div>
            <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:22px;display:flex;gap:16px;align-items:flex-start;">
                <div style="font-size:24px;">🇵🇭</div>
                <div>
                    <div style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:6px;">Made in the Philippines</div>
                    <div style="font-size:14px;color:rgba(255,255,255,.48);line-height:1.6;">Built with LTO regulations and local driving school needs in mind.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══ CONTACT ═══ -->
<section id="contact" style="position:relative;z-index:10;padding:100px 52px;">
    <div style="max-width:680px;margin:0 auto;text-align:center;">
        <p class="section-eyebrow">Get in Touch</p>
        <h2 class="section-heading" style="margin-bottom:16px;">Have questions?<br><span>We're here to help</span></h2>
        <p style="color:rgba(255,255,255,.48);margin-bottom:48px;line-height:1.7;">Whether you're a driving school admin ready to get started, an instructor with questions, or a student needing support — reach out anytime.</p>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:18px;margin-bottom:40px;">
            <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:28px 20px;text-align:center;">
                <div style="font-size:28px;margin-bottom:12px;">📧</div>
                <div style="font-size:12px;font-weight:700;color:rgba(255,255,255,.45);letter-spacing:1px;text-transform:uppercase;margin-bottom:6px;">Email</div>
                <div style="font-size:14px;color:var(--sky);">support@digitract.ph</div>
            </div>
            <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:28px 20px;text-align:center;">
                <div style="font-size:28px;margin-bottom:12px;">📱</div>
                <div style="font-size:12px;font-weight:700;color:rgba(255,255,255,.45);letter-spacing:1px;text-transform:uppercase;margin-bottom:6px;">Phone</div>
                <div style="font-size:14px;color:var(--sky);">+63 912 345 6789</div>
            </div>
            <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:28px 20px;text-align:center;">
                <div style="font-size:28px;margin-bottom:12px;">📍</div>
                <div style="font-size:12px;font-weight:700;color:rgba(255,255,255,.45);letter-spacing:1px;text-transform:uppercase;margin-bottom:6px;">Location</div>
                <div style="font-size:14px;color:var(--sky);">Metro Manila, PH</div>
            </div>
        </div>
        <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:20px;padding:36px;">
            <p style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;margin-bottom:8px;">Ready to get started?</p>
            <p style="font-size:14px;color:rgba(255,255,255,.45);margin-bottom:24px;">Create your instructor account or sign up as a student today.</p>
            <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
                <button class="hbtn hbtn-p" onclick="openM('instModal')" style="padding:12px 26px;font-size:15px;"><i class="fas fa-chalkboard-user"></i> Instructor Sign Up</button>
                <button class="hbtn hbtn-s" onclick="openM('stuModal')" style="padding:12px 26px;font-size:15px;"><i class="fas fa-user-graduate"></i> Student Sign Up</button>
            </div>
        </div>
    </div>
</section>

<footer style="position:relative;z-index:10;text-align:center;padding:30px 24px;border-top:1px solid rgba(255,255,255,.06);font-size:13px;color:rgba(255,255,255,.28);">
    © <?= date('Y') ?> <strong style="color:var(--gold);font-weight:600;">Digitract</strong> — Instructor Scheduling & Performance Monitoring System
</footer>


<!-- ═══════════════════════════════
     INSTRUCTOR MODAL
═══════════════════════════════ -->
<div class="overlay" id="instModal" onclick="overlayClose(event,'instModal')">
<div class="modal">
    <button class="modal-x" onclick="closeM('instModal')"><i class="fas fa-times"></i></button>
    <div class="mico" style="background:rgba(59,130,246,.14);">🧑‍🏫</div>
    <p class="mtitle">Instructor Portal</p>
    <p class="msub">Sign in or create your instructor account</p>

    <div class="mtabs">
        <button class="mtab on" onclick="itab('login')">Sign In</button>
        <button class="mtab" onclick="itab('signup')">Sign Up</button>
    </div>

    <div id="iAlert" class="malert"></div>

    <!-- INSTRUCTOR LOGIN -->
    <div id="iLoginForm">
        <form method="POST" action="auth/instructor_login.php" autocomplete="off">
            <input type="hidden" name="csrf" value="<?= bin2hex(random_bytes(16)) ?>">
            <div class="fg">
                <label class="flabel">Email Address</label>
                <div class="fwrap">
                    <i class="fas fa-envelope fico"></i>
                    <input type="email" name="email" class="finput" placeholder="your@email.com" required>
                </div>
            </div>
            <div class="fg">
                <label class="flabel">Password</label>
                <div class="fwrap">
                    <i class="fas fa-lock fico"></i>
                    <input type="password" name="password" id="iPwd" class="finput" placeholder="Enter password" required>
                    <i class="fas fa-eye ftoggle" onclick="tpwd('iPwd',this)"></i>
                </div>
            </div>
            <button type="submit" name="inst_login" class="msub-btn msub-inst mt-2">
                <i class="fas fa-arrow-right-to-bracket"></i> Sign In
            </button>
        </form>
        <div class="mfooter"><a href="auth/instructor_forgot.php">Forgot password?</a></div>
    </div>

    <!-- INSTRUCTOR SIGNUP -->
    <div id="iSignupForm" style="display:none">
        <div class="note"><i class="fas fa-info-circle"></i> Your account will require admin approval. You'll be notified by email once verified.</div>
        <form method="POST" action="auth/instructor_register.php" autocomplete="off">
            <input type="hidden" name="csrf" value="<?= bin2hex(random_bytes(16)) ?>">
            <div class="fg">
                <label class="flabel">Full Name</label>
                <div class="fwrap"><i class="fas fa-user fico"></i><input type="text" name="name" class="finput" placeholder="Juan dela Cruz" required></div>
            </div>
            <div class="fg">
                <label class="flabel">Email Address</label>
                <div class="fwrap"><i class="fas fa-envelope fico"></i><input type="email" name="email" class="finput" placeholder="your@email.com" required></div>
            </div>
            <div class="fg">
                <label class="flabel">LTO License Number</label>
                <div class="fwrap"><i class="fas fa-id-card fico"></i><input type="text" name="license_number" class="finput" placeholder="e.g. N01-00-000000" required></div>
            </div>
            <div class="fg">
                <label class="flabel">Phone Number</label>
                <div class="fwrap"><i class="fas fa-phone fico"></i><input type="tel" name="phone" class="finput" placeholder="09XX XXX XXXX"></div>
            </div>
            <div class="fg">
                <label class="flabel">Password</label>
                <div class="fwrap">
                    <i class="fas fa-lock fico"></i>
                    <input type="password" name="password" id="iRegPwd" class="finput" placeholder="Min 8 characters" required minlength="8">
                    <i class="fas fa-eye ftoggle" onclick="tpwd('iRegPwd',this)"></i>
                </div>
            </div>
            <button type="submit" name="inst_register" class="msub-btn msub-inst">
                <i class="fas fa-user-plus"></i> Request Account
            </button>
        </form>
    </div>
</div>
</div>


<!-- ═══════════════════════════════
     STUDENT MODAL  (Gmail OTP)
═══════════════════════════════ -->
<div class="overlay" id="stuModal" onclick="overlayClose(event,'stuModal')">
<div class="modal">
    <button class="modal-x" onclick="closeM('stuModal')"><i class="fas fa-times"></i></button>
    <div class="mico" style="background:rgba(245,158,11,.14);">🎓</div>
    <p class="mtitle">Student Portal</p>
    <p class="msub" id="stuModalSub">Use your Gmail account to continue</p>

    <div class="sdots"><div class="sdot on" id="sd1"></div><div class="sdot" id="sd2"></div></div>

    <div class="mtabs" id="stuTabs">
        <button class="mtab on" onclick="stab('login')">Sign In</button>
        <button class="mtab" onclick="stab('signup')">Sign Up</button>
    </div>

    <div id="sAlert" class="malert"></div>

    <!-- STEP 1: EMAIL ENTRY -->
    <div id="sStep1">

        <!-- Student Login -->
        <div id="sLoginForm">
            <div class="fg">
                <label class="flabel">Gmail Address</label>
                <div class="fwrap">
                    <i class="fab fa-google fico"></i>
                    <input type="email" id="sLEmail" class="finput" placeholder="yourname@gmail.com" required>
                </div>
            </div>
            <button type="button" class="msub-btn msub-stu" onclick="sendOTP('login')">
                <i class="fas fa-paper-plane"></i> Send OTP to Gmail
            </button>
        </div>

        <!-- Student Signup -->
        <div id="sSignupForm" style="display:none">
            <div class="fg">
                <label class="flabel">Full Name</label>
                <div class="fwrap"><i class="fas fa-user fico"></i><input type="text" id="sName" class="finput" placeholder="Maria Santos" required></div>
            </div>
            <div class="fg">
                <label class="flabel">Gmail Address</label>
                <div class="fwrap"><i class="fab fa-google fico"></i><input type="email" id="sSEmail" class="finput" placeholder="yourname@gmail.com" required></div>
            </div>
            <div class="fg">
                <label class="flabel">Phone Number</label>
                <div class="fwrap"><i class="fas fa-phone fico"></i><input type="tel" id="sPhone" class="finput" placeholder="09XX XXX XXXX"></div>
            </div>
            <button type="button" class="msub-btn msub-stu" onclick="sendOTP('signup')">
                <i class="fas fa-paper-plane"></i> Send OTP to Gmail
            </button>
        </div>

    </div><!-- /sStep1 -->

    <!-- STEP 2: OTP VERIFICATION -->
    <div id="sStep2" style="display:none">
        <p style="text-align:center;font-size:14px;color:rgba(255,255,255,.52);margin-bottom:20px;">
            Enter the 6-digit code sent to<br><strong id="otpTarget" style="color:#fff;word-break:break-all;"></strong>
        </p>
        <div class="otp-row">
            <input type="text" class="obox" maxlength="1" id="o0" oninput="onext(this,0)" onkeydown="oprev(event,0)">
            <input type="text" class="obox" maxlength="1" id="o1" oninput="onext(this,1)" onkeydown="oprev(event,1)">
            <input type="text" class="obox" maxlength="1" id="o2" oninput="onext(this,2)" onkeydown="oprev(event,2)">
            <input type="text" class="obox" maxlength="1" id="o3" oninput="onext(this,3)" onkeydown="oprev(event,3)">
            <input type="text" class="obox" maxlength="1" id="o4" oninput="onext(this,4)" onkeydown="oprev(event,4)">
            <input type="text" class="obox" maxlength="1" id="o5" oninput="onext(this,5)" onkeydown="oprev(event,5)">
        </div>
        <p class="otp-hint">Didn't get it? <a id="resendA" onclick="resend()">Resend</a> <span id="otpClock" style="color:rgba(255,255,255,.28);"></span></p>
        <button type="button" class="msub-btn msub-stu" onclick="verifyOTP()">
            <i class="fas fa-shield-check"></i> Verify & Continue
        </button>
        <div style="text-align:center;margin-top:14px;">
            <a onclick="backS1()" style="font-size:13px;color:rgba(255,255,255,.38);cursor:pointer;">
                <i class="fas fa-arrow-left"></i> Use a different email
            </a>
        </div>
    </div>

</div>
</div>


<!-- ═══ JS ═══ -->
<script>
// ── nav scroll ──
window.addEventListener('scroll', () => document.getElementById('nav').classList.toggle('scrolled', scrollY > 40));

// ── modal helpers ──
function openM(id) { document.getElementById(id).classList.add('on'); document.body.style.overflow='hidden'; }
function closeM(id) { document.getElementById(id).classList.remove('on'); document.body.style.overflow=''; }
function overlayClose(e,id) { if(e.target===document.getElementById(id)) closeM(id); }
document.addEventListener('keydown', e => { if(e.key==='Escape') ['instModal','stuModal'].forEach(closeM); });

// ── instructor tabs ──
function itab(t) {
    ['iLoginForm','iSignupForm'].forEach(x=>document.getElementById(x).style.display='none');
    document.getElementById(t==='login'?'iLoginForm':'iSignupForm').style.display='block';
    document.querySelectorAll('#instModal .mtab').forEach((b,i)=>b.classList.toggle('on',(i===0&&t==='login')||(i===1&&t==='signup')));
    clearA('iAlert');
}

// ── student tabs ──
function stab(t) {
    document.getElementById('sLoginForm').style.display  = t==='login'  ? 'block' : 'none';
    document.getElementById('sSignupForm').style.display = t==='signup' ? 'block' : 'none';
    document.querySelectorAll('#stuModal .mtab').forEach((b,i)=>b.classList.toggle('on',(i===0&&t==='login')||(i===1&&t==='signup')));
    backS1(false); clearA('sAlert');
}

// ── password toggle ──
function tpwd(id,icon) {
    const el=document.getElementById(id), show=el.type==='password';
    el.type=show?'text':'password';
    icon.className=show?'fas fa-eye-slash ftoggle':'fas fa-eye ftoggle';
}

// ── alert helpers ──
function showA(id,type,msg) {
    const el=document.getElementById(id);
    el.className=`malert on ${type}`;
    el.innerHTML=`<i class="fas fa-${type==='err'?'circle-exclamation':type==='suc'?'circle-check':'circle-info'}"></i><span>${msg}</span>`;
}
function clearA(id) { const el=document.getElementById(id); el.className='malert'; el.innerHTML=''; }

// ── OTP state ──
let _email='', _action='', _timer=null;

function onext(el,i) {
    el.value=el.value.replace(/\D/g,'');
    if(el.value&&i<5) document.getElementById(`o${i+1}`).focus();
    if([...Array(6)].every((_,j)=>document.getElementById(`o${j}`).value)) verifyOTP();
}
function oprev(e,i) { if(e.key==='Backspace'&&!document.getElementById(`o${i}`).value&&i>0) { document.getElementById(`o${i-1}`).focus(); } }

function sdots(s) {
    document.getElementById('sd1').classList.toggle('on',s===1);
    document.getElementById('sd2').classList.toggle('on',s===2);
}

async function sendOTP(action) {
    clearA('sAlert'); _action=action;
    let email, name='', phone='';
    if(action==='login') {
        email=document.getElementById('sLEmail').value.trim();
    } else {
        name=document.getElementById('sName').value.trim();
        email=document.getElementById('sSEmail').value.trim();
        phone=document.getElementById('sPhone').value.trim();
        if(!name){ showA('sAlert','err','Please enter your full name.'); return; }
    }
    if(!email||!email.toLowerCase().endsWith('@gmail.com')){
        showA('sAlert','err','Please enter a valid Gmail address (@gmail.com).');
        return;
    }
    showA('sAlert','inf','<i class="fas fa-circle-notch fa-spin"></i>&nbsp;Sending OTP to your Gmail…');
    try {
        const r=await fetch('auth/student_send_otp.php',{
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body:JSON.stringify({email,name,phone,action})
        });
        const d=await r.json();
        if(d.success){
            _email=email;
            document.getElementById('otpTarget').textContent=email;
            document.getElementById('sStep1').style.display='none';
            document.getElementById('sStep2').style.display='block';
            document.getElementById('stuTabs').style.display='none';
            sdots(2);
            document.getElementById('o0').focus();
            startTimer(300);
            showA('sAlert','suc','OTP sent! Check your Gmail inbox (and spam folder).');
        } else {
            showA('sAlert','err',d.message||'Failed to send OTP. Please try again.');
        }
    } catch(e){ showA('sAlert','err','Network error. Please try again.'); }
}

async function verifyOTP() {
    const otp=[...Array(6)].map((_,i)=>document.getElementById(`o${i}`).value).join('');
    if(otp.length<6){ showA('sAlert','err','Please enter all 6 digits.'); return; }
    showA('sAlert','inf','<i class="fas fa-circle-notch fa-spin"></i>&nbsp;Verifying…');
    try {
        const r=await fetch('auth/student_verify_otp.php',{
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body:JSON.stringify({email:_email,otp,action:_action})
        });
        const d=await r.json();
        if(d.success){
            showA('sAlert','suc','✓ Verified! Redirecting you now…');
            setTimeout(()=>{ window.location.href=d.redirect||'student/dashboard.php'; },900);
        } else {
            showA('sAlert','err',d.message||'Invalid or expired OTP.');
            [...Array(6)].forEach((_,i)=>document.getElementById(`o${i}`).value='');
            document.getElementById('o0').focus();
        }
    } catch(e){ showA('sAlert','err','Network error. Please try again.'); }
}

function backS1(resetAlert=true) {
    document.getElementById('sStep1').style.display='block';
    document.getElementById('sStep2').style.display='none';
    document.getElementById('stuTabs').style.display='flex';
    sdots(1); clearInterval(_timer);
    document.getElementById('otpClock').textContent='';
    [...Array(6)].forEach((_,i)=>document.getElementById(`o${i}`).value='');
    if(resetAlert) clearA('sAlert');
}

async function resend() {
    const a=document.getElementById('resendA');
    if(a.dataset.locked) return;
    await sendOTP(_action);
}

function startTimer(s) {
    clearInterval(_timer);
    const a=document.getElementById('resendA'), c=document.getElementById('otpClock');
    a.dataset.locked='1'; a.style.color='rgba(255,255,255,.25)'; a.style.cursor='default';
    _timer=setInterval(()=>{
        if(s<=0){
            clearInterval(_timer); c.textContent='';
            a.style.color=''; a.style.cursor='pointer'; delete a.dataset.locked;
        } else {
            const m=Math.floor(s/60), sec=s%60;
            c.textContent=` (${m}:${sec.toString().padStart(2,'0')})`;
            s--;
        }
    },1000);
}

// ── Flash from PHP session ──
window.addEventListener('DOMContentLoaded',()=>{
    <?php if($flash_err): ?>
    showA('<?= $open_modal==="stu"?"sAlert":"iAlert" ?>','err',<?= json_encode($flash_err) ?>);
    openM('<?= $open_modal==="stu"?"stuModal":"instModal" ?>');
    <?php endif; ?>
    <?php if($flash_suc): ?>
    showA('<?= $open_modal==="stu"?"sAlert":"iAlert" ?>','suc',<?= json_encode($flash_suc) ?>);
    openM('<?= $open_modal==="stu"?"stuModal":"instModal" ?>');
    <?php endif; ?>
});
</script>
</body>
</html>
