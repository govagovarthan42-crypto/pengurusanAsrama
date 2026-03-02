<?php
session_start();
include('connect.php');

$error = "";

// Elak back selepas logout
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // SANITIZE INPUT
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "Sila isi semua maklumat.";
    } else {

        // Dapatkan pengguna dari DB
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Semak kata laluan
            if (password_verify($password, $user['password'])) {

                // SESSION SECURITY
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username']; // penting untuk sync dengan hostel_registration
                $_SESSION['role'] = $user['role'];

                // REDIRECT BERDASARKAN ROLE
                if ($user['role'] === "admin") {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: index.php"); // user biasa
                }
                exit();

            } else {
                $error = "Username atau password salah.";
            }

        } else {
            $error = "Username atau password salah.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Sistem Pengurusan Asrama</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap');

    body {
        margin: 0;
        padding: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #000;
        font-family: 'Nunito', sans-serif;
        background: radial-gradient(circle at top left, #2b2b2b, #000);
        overflow: hidden;
    }

    .container {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 15px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.9);
        backdrop-filter: blur(15px);
        padding: 0;
        display: flex;
        overflow: hidden;
        width: 900px;
        height: 600px;
        animation: fadeIn 0.7s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }

    .login-form-container {
        padding: 60px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        width: 100%;
        max-width: 500px;
    }

    h1.welcome-heading {
        text-align: center;
        color: #fff;
        font-size: 36px;
        font-weight: bold;
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: 2px;
        background: -webkit-linear-gradient(45deg, #ff416c, #ff4b2b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    h2 {
        text-align: center;
        color: #fff;
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 30px;
    }

    .form-control {
        background-color: rgba(211, 182, 182, 0.1);
        color: #fff;
        border: 1px solid #5c4a85;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 10px;
        font-size: 16px;
    }

    .form-control::placeholder {
        color: #fff;
    }

    .btn-login {
        width: 100%;
        padding: 15px;
        font-size: 18px;
        background: linear-gradient(45deg, #ff416c, #ff4b2b);
        border: none;
        border-radius: 50px;
        color: #fff;
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .btn-login:hover {
        background: linear-gradient(45deg, #ff4b2b, #ff416c);
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(255, 75, 43, 0.5);
    }

    .alert {
        margin-bottom: 20px;
        font-size: 14px;
        color: #ff4b4b;
        text-align: center;
    }

    .signup-link {
        text-align: center;
        color: #fff;
        margin-top: 20px;
    }

    .signup-link a {
        color: #ff416c;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .signup-link a:hover {
        color: #ff4b2b;
    }

    .login-image {
        background-image: url('DSC_0035.jpg');
        background-size: cover;
        background-position: center;
        width: 50%;
    }

    @media (max-width: 1024px) {
        body { display: block; }
        .container { width: 95%; height: auto; flex-direction: column; }
        .login-image { display: none; }
    }
</style>
</head>
<body>
<div class="container">
    <div class="login-image"></div>
    <div class="login-form-container">
        <h1 class="welcome-heading">Selamat Datang ke Pendaftaran Asrama</h1>
        <h2>Log Masuk</h2>

        <?php if (!empty($error)): ?>
            <div class="alert"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <input type="text" class="form-control" id="username" name="username" placeholder="Nama Pengguna" required>
            <input type="password" class="form-control" id="password" name="password" placeholder="Kata Laluan" required>
            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" onclick="togglePass()">
                <label class="form-check-label text-white">Show Password</label>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>

        <div class="signup-link">
            <p>Belum ada akaun? <a href="signup.php">Daftar Sekarang</a></p>
        </div>
    </div>
</div>

<script>
function togglePass() {
    var x = document.getElementById("password");
    x.type = x.type === "password" ? "text" : "password";
}
</script>
</body>
</html>