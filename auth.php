<?php
session_start();
require 'config.php';

$action = $_POST['action'] ?? '';
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($action === 'register') {
    // Validasi input
    if (empty($username) || empty($password)) {
        header('Location: register.php?error=' . urlencode('Username dan password tidak boleh kosong!'));
        exit;
    }

    if (strlen($username) < 3) {
        header('Location: register.php?error=' . urlencode('Username minimal 3 karakter!'));
        exit;
    }

    if (strlen($password) < 6) {
        header('Location: register.php?error=' . urlencode('Password minimal 6 karakter!'));
        exit;
    }

    // Cek apakah username sudah digunakan
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $checkStmt->bind_param("s", $username);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        header('Location: register.php?error=' . urlencode('Username sudah digunakan! Silakan pilih username lain.'));
        exit;
    }

    // Proses registrasi
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hash);

    if ($stmt->execute()) {
        header('Location: login.php?success=' . urlencode('Registrasi berhasil! Silakan login dengan akun baru Anda.'));
        exit;
    } else {
        header('Location: register.php?error=' . urlencode('Gagal mendaftar. Silakan coba lagi.'));
        exit;
    }
} elseif ($action === 'login') {
    // Validasi input
    if (empty($username) || empty($password)) {
        header('Location: login.php?error=' . urlencode('Username dan password tidak boleh kosong!'));
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = $user['username'];
        header('Location: index.php');
        exit;
    } else {
        header('Location: login.php?error=' . urlencode('Username atau password salah! Silakan coba lagi.'));
        exit;
    }
}
?>