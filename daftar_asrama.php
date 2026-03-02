<?php
session_start(); // betulkan fungsi di sini
include('connect.php');

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_SESSION['username'];
    $user_id = $_SESSION['user_id']; // pastikan user_id disimpan dalam session semasa login

    $name = trim($_POST['name']);
    $phone_number = trim($_POST['phone_number']);
    $room_number = trim($_POST['room_number']);

    if (empty($name) || empty($phone_number)) {
        $error = "Sila isi semua maklumat.";
    } else {

        // check if user already exists
        $check = $conn->prepare("SELECT * FROM hostel_registration WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            // update existing user
            $stmt = $conn->prepare("UPDATE hostel_registration SET name=?, room_number=?, phone_number=? WHERE email=?");
            $stmt->bind_param("ssss", $name, $room_number, $phone_number, $email);
        } else {
            // insert new
            $stmt = $conn->prepare("INSERT INTO hostel_registration (user_id, name, room_number, phone_number, email) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issss", $user_id, $name, $room_number, $phone_number, $email);
        }

        if ($stmt->execute()) {
            header("Location:select_bilik.php");
            exit();
        } else {
            $error = "Pendaftaran gagal: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Asrama</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css">
<style>
body {
    background-color: #121212;
    color: #fff;
    font-family: 'Poppins', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
.container {
    background: rgba(0,0,0,0.8);
    padding: 30px;
    border-radius: 15px;
    width: 100%;
    max-width: 500px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.4);
    backdrop-filter: blur(12px);
}
h1 { color: #ff5a81; text-align: center; margin-bottom: 20px; }
.form-label { color: #e0d4f7; font-weight: 600; }
.form-control {
    background-color: rgba(255,255,255,0.1);
    color: #fff;
    border: 1px solid #5c4a85;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
}
.btn-primary {
    background: linear-gradient(135deg, #ff4081, #ff80ab);
    border: none;
    padding: 12px;
    font-weight: 600;
    width: 100%;
    margin-top: 15px;
}
.btn-primary:hover {
    background: linear-gradient(135deg, #ff80ab, #ff4081);
}
.form-text { font-size: 12px; color: #aaa; text-align: center; margin-top: 15px; }
</style>
</head>
<body>
<div class="container">
    <h1>Daftar Asrama</h1>
    <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form action="" method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Penuh</label>
            <input type="text" class="form-control" name="name" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nombor Daftar Pelajar</label>
            <input type="text" class="form-control" name="room_number" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nombor Telefon</label>
            <input type="text" class="form-control" name="phone_number" required>
        </div>
        <button type="submit" class="btn btn-primary">Daftar</button>
        <p class="form-text">Pastikan maklumat anda tepat sebelum mendaftar.</p>
    </form>
</div>
</body>
</html>