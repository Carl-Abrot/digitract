<?php
// student/send_otp.php
// Accepts JSON POST: { "email": "user@gmail.com" }
// Returns JSON:      { "success": true } or { "success": false, "message": "..." }

session_start();
require_once '../includes/db.php';

header('Content-Type: application/json');

// ── Parse input ────────────────────────────────────────────
$input = json_decode(file_get_contents('php://input'), true);
$email = filter_var(trim($input['email'] ?? ''), FILTER_SANITIZE_EMAIL);

// ── Validate Gmail ─────────────────────────────────────────
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with($email, '@gmail.com')) {
    echo json_encode(['success' => false, 'message' => 'A valid Gmail address is required.']);
    exit;
}

// ── Rate limit: max 3 OTPs per 10 minutes per email ────────
$rateKey = 'otp_rate_' . md5($email);
if (!isset($_SESSION[$rateKey])) $_SESSION[$rateKey] = ['count' => 0, 'since' => time()];
if (time() - $_SESSION[$rateKey]['since'] > 600) {
    $_SESSION[$rateKey] = ['count' => 0, 'since' => time()];
}
if ($_SESSION[$rateKey]['count'] >= 3) {
    echo json_encode(['success' => false, 'message' => 'Too many OTP requests. Please wait 10 minutes.']);
    exit;
}

try {
    $db = getDB();

    // ── Check student exists ────────────────────────────────
    $stmt = $db->prepare("SELECT id, name, status FROM students WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $student = $stmt->fetch();

    if (!$student) {
        echo json_encode(['success' => false, 'message' => 'Email not registered. Please sign up first.']);
        exit;
    }
    if ($student['status'] === 'inactive') {
        echo json_encode(['success' => false, 'message' => 'Your account is inactive. Contact the admin.']);
        exit;
    }

    // ── Generate OTP ────────────────────────────────────────
    $otp     = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $otpHash = password_hash($otp, PASSWORD_BCRYPT);
    $expires = date('Y-m-d H:i:s', time() + 600); // 10 minutes

    // ── Store OTP ───────────────────────────────────────────
    // Delete any old OTPs for this student first
    $del = $db->prepare("DELETE FROM student_otps WHERE student_id = ?");
    $del->execute([$student['id']]);

    $ins = $db->prepare("INSERT INTO student_otps (student_id, otp_hash, expires_at) VALUES (?, ?, ?)");
    $ins->execute([$student['id'], $otpHash, $expires]);

    // ── Send OTP via PHPMailer ──────────────────────────────
    // Make sure PHPMailer is installed via Composer:
    //   composer require phpmailer/phpmailer
    // OR download manually and adjust the require path below.

    require_once '../vendor/autoload.php'; // Composer autoloader

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    $mail = new PHPMailer(true);
    try {
        // ── SMTP config (Gmail App Password recommended) ──
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your_school_email@gmail.com'; // ← CHANGE THIS
        $mail->Password   = 'your_app_password_here';       // ← CHANGE THIS (Gmail App Password)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('your_school_email@gmail.com', 'Digitract');
        $mail->addAddress($email, $student['name']);

        $mail->isHTML(true);
        $mail->Subject = "Your Digitract OTP: $otp";
        $mail->Body    = "
        <div style='font-family:sans-serif;max-width:480px;margin:0 auto;padding:32px;background:#f9fafb;border-radius:12px;'>
          <div style='text-align:center;margin-bottom:24px;'>
            <div style='font-size:32px;'>🚗</div>
            <h2 style='font-family:sans-serif;color:#0b1437;font-size:22px;margin:8px 0 4px;'>Digitract</h2>
            <p style='color:#718096;font-size:14px;margin:0;'>Driving School Portal</p>
          </div>
          <div style='background:#fff;border-radius:10px;padding:28px;border:1px solid #e5e7eb;'>
            <p style='color:#374151;font-size:15px;margin-bottom:20px;'>
              Hi <strong>{$student['name']}</strong>,<br><br>
              Your one-time login code is:
            </p>
            <div style='text-align:center;margin:24px 0;'>
              <span style='font-size:42px;font-weight:800;letter-spacing:12px;color:#10b981;font-family:monospace;'>{$otp}</span>
            </div>
            <p style='color:#9ca3af;font-size:13px;text-align:center;'>This code expires in <strong>10 minutes</strong>.<br>Do not share this code with anyone.</p>
          </div>
          <p style='color:#d1d5db;font-size:12px;text-align:center;margin-top:20px;'>© " . date('Y') . " Digitract. If you didn't request this, ignore this email.</p>
        </div>";
        $mail->AltBody = "Your Digitract OTP is: $otp (expires in 10 minutes)";

        $mail->send();

        // Update rate limit
        $_SESSION[$rateKey]['count']++;

        echo json_encode(['success' => true]);

    } catch (Exception $e) {
        error_log("PHPMailer error: " . $mail->ErrorInfo);
        echo json_encode(['success' => false, 'message' => 'Failed to send email. Please try again.']);
    }

} catch (PDOException $e) {
    error_log("OTP DB error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'System error. Please try again.']);
}
