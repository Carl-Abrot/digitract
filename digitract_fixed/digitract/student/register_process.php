<?php
// student/register_process.php
session_start();
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit;
}

$name     = htmlspecialchars(trim($_POST['name']             ?? ''));
$email    = filter_var(trim($_POST['email']                  ?? ''), FILTER_SANITIZE_EMAIL);
$phone    = htmlspecialchars(trim($_POST['phone']            ?? ''));
$password = trim($_POST['password']                          ?? '');
$confirm  = trim($_POST['confirm_password']                  ?? '');

// ── Validations ───────────────────────────────────────────
$errors = [];
if (empty($name))                              $errors[] = 'Full name is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
if (!str_ends_with($email, '@gmail.com'))       $errors[] = 'Only Gmail addresses are accepted.';
if (strlen($password) < 8)                      $errors[] = 'Password must be at least 8 characters.';
if ($password !== $confirm)                     $errors[] = 'Passwords do not match.';

if (!empty($errors)) {
    $_SESSION['reg_error'] = implode(' ', $errors);
    header("Location: ../index.php?modal=signup&err=validation");
    exit;
}

try {
    $db = getDB();

    // ── Check email already registered ───────────────────
    $check = $db->prepare("SELECT id FROM students WHERE email = ? LIMIT 1");
    $check->execute([$email]);
    if ($check->fetch()) {
        $_SESSION['reg_error'] = 'This Gmail is already registered. Please log in instead.';
        header("Location: ../index.php?modal=signup&err=duplicate");
        exit;
    }

    // ── Insert student ───────────────────────────────────
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $ins  = $db->prepare("INSERT INTO students (name, email, phone, password_hash, status, created_at) VALUES (?, ?, ?, ?, 'active', NOW())");
    $ins->execute([$name, $email, $phone, $hash]);

    // ── Auto-login after registration ────────────────────
    $newId = $db->lastInsertId();
    session_regenerate_id(true);
    $_SESSION['stud_logged_in'] = true;
    $_SESSION['stud_id']        = $newId;
    $_SESSION['stud_name']      = $name;
    $_SESSION['stud_email']     = $email;
    $_SESSION['stud_expire']    = time() + (30 * 60);

    header("Location: dashboard.php");
    exit;

} catch (PDOException $e) {
    error_log("Registration error: " . $e->getMessage());
    $_SESSION['reg_error'] = 'System error. Please try again.';
    header("Location: ../index.php?modal=signup&err=system");
    exit;
}
