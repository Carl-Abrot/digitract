<?php
session_start();

// Only handle POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['admin_login'])) {
    header("Location: admin_login.php");
    exit;
}

// ── Sanitize inputs ──
$email     = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$password  = trim($_POST['password'] ?? '');
$latitude  = filter_var($_POST['latitude']  ?? '', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
$longitude = filter_var($_POST['longitude'] ?? '', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
$neighbourhood = htmlspecialchars(trim($_POST['neighbourhood'] ?? ''));
$municipality  = htmlspecialchars(trim($_POST['municipality']  ?? ''));

// ── Rate limiting: max 5 attempts per 10 minutes ──
$ip = $_SERVER['REMOTE_ADDR'];
if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
if (!isset($_SESSION['attempt_time']))   $_SESSION['attempt_time']   = time();

if (time() - $_SESSION['attempt_time'] > 600) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['attempt_time']   = time();
}
if ($_SESSION['login_attempts'] >= 5) {
    $_SESSION['error'] = 'Too many failed attempts. Please wait 10 minutes.';
    header("Location: admin_login.php");
    exit;
}

// ── Database connection ──
// Replace with your actual DB config
$host   = 'localhost';
$dbname = 'digitract';
$dbuser = 'root';
$dbpass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $dbuser, $dbpass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    // ── Fetch admin by email ──
    $stmt = $pdo->prepare("SELECT id, name, email, password_hash, is_active FROM admins WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && $admin['is_active'] && password_verify($password, $admin['password_hash'])) {

        // ── Success ──
        $_SESSION['login_attempts'] = 0;
        session_regenerate_id(true);

        $_SESSION['admin_access']  = true;
        $_SESSION['admin_id']      = $admin['id'];
        $_SESSION['admin_name']    = $admin['name'];
        $_SESSION['admin_email']   = $admin['email'];
        $_SESSION['admin_expire']  = time() + (30 * 60);
        $_SESSION['last_regen']    = time();

        // Log login with geolocation (optional)
        try {
            $logStmt = $pdo->prepare("
                INSERT INTO admin_login_logs (admin_id, ip_address, latitude, longitude, neighbourhood, municipality, logged_at)
                VALUES (?, ?, ?, ?, ?, ?, NOW())
            ");
            $logStmt->execute([$admin['id'], $ip, $latitude ?: null, $longitude ?: null, $neighbourhood, $municipality]);
        } catch (Exception $e) {
            // Log table may not exist yet — fail silently
        }

        header("Location: dashboard.php");
        exit;

    } else {
        $_SESSION['login_attempts']++;
        $_SESSION['error'] = 'Invalid email or password. Please try again.';
        header("Location: admin_login.php");
        exit;
    }

} catch (PDOException $e) {
    // Don't expose DB errors to users
    error_log("Admin login DB error: " . $e->getMessage());
    $_SESSION['error'] = 'A system error occurred. Please try again later.';
    header("Location: admin_login.php");
    exit;
}
?>
