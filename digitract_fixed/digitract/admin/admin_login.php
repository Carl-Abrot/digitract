<?php
session_start();

// If already logged in as admin, redirect to dashboard
if (
    isset($_SESSION['admin_access']) &&
    $_SESSION['admin_access'] === true &&
    isset($_SESSION['admin_expire']) &&
    time() <= $_SESSION['admin_expire']
) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – Digitract</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- SB Admin 2 Bootstrap base -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css">
    <style>
        :root {
            --navy:   #0b1437;
            --blue:   #1a3a8f;
            --accent: #2f80ed;
            --gold:   #f5a623;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            background: var(--navy);
            overflow: hidden;
        }

        /* left panel */
        .panel-left {
            flex: 1;
            background: linear-gradient(160deg, #0b1437 0%, #1a3a8f 100%);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }
        .panel-left::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(47,128,237,.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(47,128,237,.1) 1px, transparent 1px);
            background-size: 44px 44px;
        }
        .blob-l {
            position: absolute;
            border-radius: 50%; filter: blur(80px); opacity: .3; pointer-events: none;
        }
        .blob-l-1 { width: 350px; height: 350px; background: #2f80ed; top: -80px; left: -80px; }
        .blob-l-2 { width: 250px; height: 250px; background: #f5a623; bottom: -60px; right: -40px; opacity: .15; }

        .panel-left-content { position: relative; z-index: 2; text-align: center; color: #fff; }
        .logo-wrap {
            display: inline-flex; align-items: center; gap: 14px;
            font-family: 'Syne', sans-serif; font-size: 28px; font-weight: 800;
            margin-bottom: 48px;
        }
        .logo-icon {
            width: 48px; height: 48px;
            background: linear-gradient(135deg, var(--accent), var(--gold));
            border-radius: 12px; display: flex; align-items: center; justify-content: center;
            font-size: 22px;
        }
        .logo-icon span { color: var(--gold); }

        .illustration {
            width: 220px; height: 220px;
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 90px; margin: 0 auto 36px;
            box-shadow: 0 0 60px rgba(47,128,237,.25);
        }
        .panel-left h2 {
            font-family: 'Syne', sans-serif; font-size: 26px; font-weight: 700;
            margin-bottom: 12px;
        }
        .panel-left p { font-size: 15px; color: rgba(255,255,255,.55); line-height: 1.6; max-width: 320px; }

        /* flow steps */
        .flow-steps { margin-top: 40px; text-align: left; display: inline-block; }
        .flow-step {
            display: flex; align-items: center; gap: 14px;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .flow-step:last-child { border-bottom: none; }
        .step-num {
            width: 28px; height: 28px; border-radius: 50%;
            background: rgba(47,128,237,.25); border: 1px solid rgba(47,128,237,.5);
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; flex-shrink: 0; color: #93c5fd;
        }
        .flow-step span { font-size: 13px; color: rgba(255,255,255,.6); }

        /* right panel (form) */
        .panel-right {
            width: 480px; min-width: 340px;
            background: #fff;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 48px 40px;
        }
        .form-header { width: 100%; text-align: center; margin-bottom: 32px; }
        .shield-icon {
            width: 64px; height: 64px; border-radius: 16px;
            background: linear-gradient(135deg, #e8f0ff, #d0e2ff);
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; color: var(--accent);
            margin: 0 auto 18px;
            box-shadow: 0 4px 16px rgba(47,128,237,.2);
        }
        .form-header h1 {
            font-family: 'Syne', sans-serif; font-size: 24px; font-weight: 700;
            color: #0b1437; margin-bottom: 6px;
        }
        .form-header p { font-size: 14px; color: #718096; }

        .form-group { width: 100%; margin-bottom: 18px; }
        .form-group label {
            display: block; margin-bottom: 7px;
            font-size: 13px; font-weight: 600; color: #374151;
        }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: #9ca3af; font-size: 14px;
        }
        .form-group input {
            width: 100%; padding: 12px 12px 12px 40px;
            border: 1.5px solid #e5e7eb; border-radius: 10px;
            font-size: 15px; font-family: 'DM Sans', sans-serif;
            transition: border-color .2s, box-shadow .2s;
            color: #1a1f36;
        }
        .form-group input:focus {
            outline: none; border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(47,128,237,.12);
        }
        .toggle-pass {
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
            cursor: pointer; color: #9ca3af; font-size: 14px;
        }
        .toggle-pass:hover { color: var(--accent); }

        .submit-btn {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, var(--accent), #1a6fd8);
            color: #fff; border: none; border-radius: 10px;
            font-size: 16px; font-weight: 600; font-family: 'Syne', sans-serif;
            cursor: pointer; transition: all .2s;
            box-shadow: 0 4px 20px rgba(47,128,237,.35);
            margin-top: 6px;
        }
        .submit-btn:hover { transform: translateY(-1px); box-shadow: 0 8px 28px rgba(47,128,237,.45); }
        .submit-btn:active { transform: translateY(0); }

        .back-link {
            display: block; text-align: center; margin-top: 20px;
            font-size: 13px; color: #9ca3af; text-decoration: none;
        }
        .back-link:hover { color: var(--accent); }
        .back-link i { margin-right: 4px; }

        /* alert */
        .alert-msg {
            width: 100%; padding: 11px 14px; border-radius: 8px;
            font-size: 13px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;
        }
        .alert-error { background: #fef2f2; color: #dc2626; border: 1px solid #fca5a5; }
        .alert-success { background: #f0fdf4; color: #16a34a; border: 1px solid #86efac; }

        .location-badge {
            display: flex; align-items: center; gap: 6px;
            font-size: 12px; color: #9ca3af; margin-top: 16px;
        }
        .location-badge i { color: #10b981; }

        /* divider */
        .divider { height: 1px; background: #f0f0f0; margin: 8px 0 20px; }

        @media (max-width: 768px) {
            .panel-left { display: none; }
            .panel-right { width: 100%; padding: 32px 24px; }
        }
    </style>
</head>
<body>

<!-- LEFT PANEL -->
<div class="panel-left">
    <div class="blob-l blob-l-1"></div>
    <div class="blob-l blob-l-2"></div>
    <div class="panel-left-content">
        <div class="logo-wrap">
            <div class="logo-icon">🚗</div>
            Digi<span style="color:var(--gold)">tract</span>
        </div>
        <div class="illustration">🛡️</div>
        <h2>Admin Dashboard</h2>
        <p>Manage your driving school's instructors, schedules, compliance & performance in one place.</p>

        <div class="flow-steps">
            <div class="flow-step">
                <div class="step-num">1</div>
                <span>Login / Authentication</span>
            </div>
            <div class="flow-step">
                <div class="step-num">2</div>
                <span>Instructor Schedule Viewing</span>
            </div>
            <div class="flow-step">
                <div class="step-num">3</div>
                <span>Check Workload Distribution</span>
            </div>
            <div class="flow-step">
                <div class="step-num">4</div>
                <span>Monitor Compliance</span>
            </div>
            <div class="flow-step">
                <div class="step-num">5</div>
                <span>Review Performance Dashboard</span>
            </div>
            <div class="flow-step">
                <div class="step-num">6</div>
                <span>Update Records & Generate Reports</span>
            </div>
        </div>
    </div>
</div>

<!-- RIGHT PANEL (FORM) -->
<div class="panel-right">
    <div class="form-header">
        <div class="shield-icon"><i class="fas fa-shield-halved"></i></div>
        <h1>Admin Login</h1>
        <p>Restricted access — authorized personnel only</p>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert-msg alert-error">
            <i class="fas fa-circle-exclamation"></i>
            <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert-msg alert-success">
            <i class="fas fa-circle-check"></i>
            <?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="admin_login_process.php" autocomplete="off" style="width:100%">

        <div class="form-group">
            <label for="email">Admin Email</label>
            <div class="input-wrap">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" id="email" name="email" placeholder="admin@digitract.com" required>
            </div>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-wrap">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
                <i class="fas fa-eye toggle-pass" id="togglePass"></i>
            </div>
        </div>

        <!-- hidden geo fields -->
        <input type="hidden" id="neighbourhood" name="neighbourhood">
        <input type="hidden" id="municipality" name="municipality">
        <input type="hidden" id="latitude" name="latitude">
        <input type="hidden" id="longitude" name="longitude">

        <button type="submit" name="admin_login" class="submit-btn">
            <i class="fas fa-arrow-right-to-bracket"></i>&nbsp; Sign In to Dashboard
        </button>
    </form>

    <div class="location-badge" id="locationStatus">
        <i class="fas fa-location-dot"></i>
        <span id="locationText">Detecting location…</span>
    </div>

    <a href="../index.php" class="back-link">
        <i class="fas fa-arrow-left"></i> Back to Home
    </a>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script>
// ── Toggle password visibility ──
document.getElementById('togglePass').addEventListener('click', function () {
    const pwd = document.getElementById('password');
    const isText = pwd.type === 'text';
    pwd.type = isText ? 'password' : 'text';
    this.className = isText ? 'fas fa-eye toggle-pass' : 'fas fa-eye-slash toggle-pass';
});

// ── Geolocation + reverse geocode via local Python service ──
function getLocationAndSend() {
    if (!navigator.geolocation) {
        document.getElementById('locationText').textContent = 'Geolocation not supported';
        return;
    }
    navigator.geolocation.getCurrentPosition(function (pos) {
        const lat = pos.coords.latitude;
        const lon = pos.coords.longitude;
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lon;
        document.getElementById('locationText').textContent = `Location captured (${lat.toFixed(4)}, ${lon.toFixed(4)})`;

        fetch('http://localhost:5002/get_location', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ latitude: lat, longitude: lon })
        })
        .then(r => r.json())
        .then(data => {
            document.getElementById('neighbourhood').value = data.neighbourhood || '';
            document.getElementById('municipality').value  = data.municipality  || '';
            if (data.municipality) {
                document.getElementById('locationText').textContent =
                    `📍 ${data.neighbourhood ? data.neighbourhood + ', ' : ''}${data.municipality}`;
            }
        })
        .catch(() => { /* silent – location still captured via lat/lon */ });

    }, function (err) {
        document.getElementById('locationText').textContent = 'Location access denied';
        console.warn('Geolocation error:', err.message);
    });
}

document.addEventListener('DOMContentLoaded', getLocationAndSend);
</script>
</body>
</html>
