<?php
// instructor/login_process.php
session_start();
require_once '../includes/db.php';

// Only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit;
}

$email    = filter_var(trim($_POST['email']    ?? ''), FILTER_SANITIZE_EMAIL);
$password = trim($_POST['password'] ?? '');

if (empty($email) || empty($password)) {
    header("Location: ../index.php?err=instr_invalid&modal=instructor");
    exit;
}

// ── Rate limiting ──────────────────────────
if (!isset($_SESSION['instr_attempts']))  $_SESSION['instr_attempts'] = 0;
if (!isset($_SESSION['instr_attempt_t'])) $_SESSION['instr_attempt_t'] = time();

if (time() - $_SESSION['instr_attempt_t'] > 600) {
    $_SESSION['instr_attempts']  = 0;
    $_SESSION['instr_attempt_t'] = time();
}
if ($_SESSION['instr_attempts'] >= 5) {
    $_SESSION['error'] = 'Too many failed attempts. Wait 10 minutes.';
    header("Location: ../index.php?err=instr_locked");
    exit;
}

try {
    $db = getDB();

    // ── Fetch instructor by email ──────────
    $stmt = $db->prepare("
        SELECT id, name, email, password_hash, status, specialization, profile_photo
        FROM instructors
        WHERE email = ?
        LIMIT 1
    ");
    $stmt->execute([$email]);
    $instructor = $stmt->fetch();

    // ── Validate ──────────────────────────
    if (!$instructor || !password_verify($password, $instructor['password_hash'])) {
        $_SESSION['instr_attempts']++;
        header("Location: ../index.php?err=instr_invalid");
        exit;
    }

    if ($instructor['status'] !== 'active') {
        header("Location: ../index.php?err=instr_inactive");
        exit;
    }

    // ── Success: set session ───────────────
    $_SESSION['instr_attempts'] = 0;
    session_regenerate_id(true);

    $_SESSION['instr_logged_in']  = true;
    $_SESSION['instr_id']         = $instructor['id'];
    $_SESSION['instr_name']       = $instructor['name'];
    $_SESSION['instr_email']      = $instructor['email'];
    $_SESSION['instr_spec']       = $instructor['specialization'];
    $_SESSION['instr_photo']      = $instructor['profile_photo'];
    $_SESSION['instr_expire']     = time() + (30 * 60);
    $_SESSION['instr_last_regen'] = time();

    // Log login
    try {
        $log = $db->prepare("INSERT INTO instructor_login_logs (instructor_id, ip_address, logged_at) VALUES (?, ?, NOW())");
        $log->execute([$instructor['id'], $_SERVER['REMOTE_ADDR']]);
    } catch (Exception $e) { /* silent */ }

    header("Location: dashboard.php");
    exit;

} catch (PDOException $e) {
    error_log("Instructor login error: " . $e->getMessage());
    header("Location: ../index.php?err=system");
    exit;
}
