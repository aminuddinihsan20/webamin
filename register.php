
<?php
session_start();
// Jika pengguna sudah login, langsung arahkan ke halaman utama
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Anime Tracker</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #a3cc52;
            --light-gray: #f2f2f2;
            --dark-text: #333;
            --muted-text: #777;
        }

        body {
            background-color: #CBDCEB;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 1rem;
        }

        .login-container {
            width: 100%;
            max-width: 900px;
            background-color: white;
            border-radius: 1.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .login-image-wrapper {
            background-color: #eaf4d3;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
        }

        .login-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .login-form-wrapper {
            padding: 3rem;
        }

        .form-control {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            border: 1px solid #ddd;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(163, 204, 82, 0.25);
            border-color: var(--primary-color);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 0.5rem;
            padding: 0.75rem;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #8db340;
            border-color: #8db340;
        }

        .password-wrapper {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 1rem;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--muted-text);
        }

        @media (max-width: 767.98px) {
            .login-form-wrapper {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    
    <div class="login-container">
        <div class="row g-0">
            <div class="col-md-6 d-none d-md-block">
                <div class="login-image-wrapper h-100">
                    <img src="home.jpeg" alt="Illustration">
                </div>
            </div>

            <div class="col-md-6">
                <div class="login-form-wrapper">
                    <div class="text-start mb-4">
                        <a class="navbar-brand fw-bold fs-4" href="#">🌸 Anime Tracker</a>
                    </div>
                    
                    <h3 class="fw-bold mb-2">Create Your Account</h3>
                    <p class="text-muted mb-4">Join us and start tracking your favorite anime!</p>

                    <?php if(isset($_GET['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                            <strong>Error!</strong> <?= htmlspecialchars($_GET['error']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <?php if(isset($_GET['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <strong>Berhasil!</strong> <?= htmlspecialchars($_GET['success']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="auth.php" method="POST" id="registerForm">
                        <input type="hidden" name="action" value="register">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" id="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="password-wrapper">
                                <input type="password" name="password" id="password" class="form-control" required>
                                <i class="bi bi-eye-slash-fill password-toggle" data-target="password"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <div class="password-wrapper">
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                                <i class="bi bi-eye-slash-fill password-toggle" data-target="confirm_password"></i>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mt-3">Create Account</button>
                    </form>

                    <p class="mt-4 text-center text-muted">Already have an account? <a href="login.php" class="fw-bold text-decoration-none">Log in</a></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const registerForm = document.getElementById('registerForm');
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm_password');
        const passwordToggles = document.querySelectorAll('.password-toggle');

        // Fungsi untuk validasi password
        registerForm.addEventListener('submit', function(event) {
            if (passwordInput.value !== confirmPasswordInput.value) {
                // Hentikan pengiriman form
                event.preventDefault();
                alert('Password dan Konfirmasi Password tidak cocok!');
                confirmPasswordInput.focus();
            }
        });

        // Fungsi untuk toggle ikon mata
        passwordToggles.forEach(toggle => {
            toggle.addEventListener('click', () => {
                const targetId = toggle.getAttribute('data-target');
                const targetInput = document.getElementById(targetId);

                const type = targetInput.getAttribute('type') === 'password' ? 'text' : 'password';
                targetInput.setAttribute('type', type);

                toggle.classList.toggle('bi-eye-slash-fill');
                toggle.classList.toggle('bi-eye-fill');
            });
        });

        // Auto hide success alert setelah 5 detik
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(successAlert);
                bsAlert.close();
            }, 5000); // 5000ms = 5 detik
        }
    </script>
</body>
</html>
```