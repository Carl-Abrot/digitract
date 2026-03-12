<?php
// student/verify_otp.php
// Accepts JSON POST: { "email": "user@gmail.com", "otp": "123456" }

session_start();
require_once '../includes/db.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$email = filter_var(trim($input['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$otp   = trim($input['otp'] ?? '');

if (empty($email) || empty($otp) || strlen($otp) !== 6) {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

try {
    $db = getDB();

    // ── Get student ──────────────────────────────────────
    $stmt = $db->prepare("SELECT id, name, email, status FROM students WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $student = $stmt->fetch();

    if (!$student || $student['status'] !== 'active') {
        echo json_encode(['success' => false, 'message' => 'Account not found or inactive.']);
        exit;
    }

    // ── Get OTP record ───────────────────────────────────
    $stmt2 = $db->prepare("
        SELECT otp_hash, expires_at, used
        FROM student_otps
        WHERE student_id = ?
        ORDER BY id DESC
        LIMIT 1
    ");
    $stmt2->execute([$student['id']]);
    $otpRow = $stmt2->fetch();

    if (!$otpRow) {
        echo json_encode(['success' => false, 'message' => 'No OTP found. Please request a new one.']);
        exit;
    }
    if ($otpRow['used']) {
        echo json_encode(['success' => false, 'message' => 'OTP already used. Please request a new one.']);
        exit;
    }
    if (strtotime($otpRow['expires_at']) < time()) {
        echo json_encode(['success' => false, 'message' => 'OTP expired. Please request a new one.']);
        exit;
    }
    if (!password_verify($otp, $otpRow['otp_hash'])) {
        echo json_encode(['success' => false, 'message' => 'Incorrect OTP. Please try again.']);
        exit;
    }

    // ── Mark OTP as used ─────────────────────────────────
    $db->prepare("UPDATE student_otps SET used = 1 WHERE student_id = ?")->execute([$student['id']]);

    // ── Create session ───────────────────────────────────
    session_regenerate_id(true);
    $_SESSION['stud_logged_in'] = true;
    $_SESSION['stud_id']        = $student['id'];
    $_SESSION['stud_name']      = $student['name'];
    $_SESSION['stud_email']     = $student['email'];
    $_SESSION['stud_expire']    = time() + (30 * 60);

    // Log login
    try {
        $db->prepare("INSERT INTO student_login_logs (student_id, ip_address, logged_at) VALUES (?, ?, NOW())")
           ->execute([$student['id'], $_SERVER['REMOTE_ADDR']]);
    } catch (Exception $e) { /* silent */ }

    echo json_encode(['success' => true]);

} catch (PDOException $e) {
    error_log("OTP verify error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'System error. Try again.']);
}
