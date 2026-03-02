<?php
session_start();
include('connect.php');

// Redirect to login if not logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

/* ---------------- HELPER FUNCTION ---------------- */
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/* ---------------- FETCH USER DATA ---------------- */
function fetchUserData($conn, $email) {
    $stmt = $conn->prepare("SELECT * FROM hostel_registration WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->num_rows > 0 ? $result->fetch_assoc() : [];
    $stmt->close();
    return $data;
}

$user = fetchUserData($conn, $_SESSION['username']);

/* ---------------- HANDLE FORM SUBMISSION ---------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $room_number = trim($_POST['room_number'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $semester = trim($_POST['semester'] ?? '');
    $phone_number = trim($_POST['phone_number'] ?? '');
    $guardian_name = trim($_POST['guardian_name'] ?? '');
    $guardian_address = trim($_POST['guardian_address'] ?? '');
    $guardian_phone = trim($_POST['guardian_phone'] ?? '');
    $asrama = trim($_POST['asrama'] ?? '');
    $aras = trim($_POST['aras'] ?? '');

    $errors = [];

    if (empty($name) || empty($room_number) || empty($phone_number) || empty($asrama) || empty($aras)) {
        $errors[] = "Sila isi semua medan yang diperlukan.";
    }

    /* ---------------- PROFILE PICTURE UPLOAD ---------------- */
    $profile_picture = $user['profile_picture'] ?? '';

    if (isset($_FILES['profile_picture']) && is_uploaded_file($_FILES['profile_picture']['tmp_name'])) {

        $allowed_types = ['image/jpeg','image/png','image/gif'];
        $mime_type = mime_content_type($_FILES['profile_picture']['tmp_name']);

        if (!in_array($mime_type, $allowed_types)) {
            $errors[] = "Sila muat naik fail gambar yang sah (JPG, PNG, GIF).";
        } else {

            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $file_ext = pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION);
            $file_name = uniqid('profile_', true) . '.' . $file_ext;
            $target_file = $upload_dir . $file_name;

            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file)) {
                $profile_picture = $target_file;
            } else {
                $errors[] = "Gagal memuat naik gambar.";
            }
        }
    }

    /* ---------------- UPDATE DATABASE ---------------- */
    if (empty($errors)) {

        if (!empty($profile_picture)) {
            $stmt = $conn->prepare("UPDATE hostel_registration 
                SET name=?, room_number=?, course=?, semester=?, phone_number=?, 
                    guardian_name=?, guardian_address=?, guardian_phone=?, 
                    asrama=?, aras=?, profile_picture=? 
                WHERE email=?");

            $stmt->bind_param(
                "ssssssssssss",
                $name, $room_number, $course, $semester, $phone_number,
                $guardian_name, $guardian_address, $guardian_phone,
                $asrama, $aras, $profile_picture,
                $_SESSION['username']
            );
        } else {
            $stmt = $conn->prepare("UPDATE hostel_registration 
                SET name=?, room_number=?, course=?, semester=?, phone_number=?, 
                    guardian_name=?, guardian_address=?, guardian_phone=?, 
                    asrama=?, aras=? 
                WHERE email=?");

            $stmt->bind_param(
                "sssssssssss",
                $name, $room_number, $course, $semester, $phone_number,
                $guardian_name, $guardian_address, $guardian_phone,
                $asrama, $aras,
                $_SESSION['username']
            );
        }

        if ($stmt->execute()) {
            echo "<script>alert('Maklumat berjaya dikemaskini!');</script>";
            $user = fetchUserData($conn, $_SESSION['username']);
        } else {
            echo "<script>alert('Ralat semasa kemaskini.');</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('".implode("\\n", array_map('e', $errors))."');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Maklumat Pendaftaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background-color:#000; color:#f8f9fa; font-family:'Poppins', sans-serif; }
.container { max-width:900px; margin:30px auto; padding:20px; }
.profile-card { background:linear-gradient(145deg, #1d1f21, #292b2c); border-radius:15px; padding:40px; box-shadow:0 20px 40px rgba(0,0,0,0.2); }
.card-title { font-weight:600; text-align:center; margin-bottom:20px; color:#ffd700; }
.img-thumbnail { width:180px; height:180px; object-fit:cover; border-radius:50%; border:5px solid #ffcc00; display:block; margin:auto; }
.form-label { color:#f0f8ff; font-weight:500; }
button.btn-primary, a.btn-secondary { border-radius:25px; padding:12px 20px; font-weight:500; }
a.btn-secondary { display:block; text-align:center; margin-top:10px; }
</style>
</head>

<body>
<div class="container">
<div class="profile-card">

<h3 class="card-title">Maklumat Pendaftaran Bilik</h3>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3 text-center">
<?php if (!empty($user['profile_picture'])): ?>
    <img src="<?php echo e($user['profile_picture']); ?>" class="img-thumbnail">
<?php else: ?>
    <img src="https://via.placeholder.com/200" class="img-thumbnail">
<?php endif; ?>
</div>

<div class="row">
<div class="col-md-6">

<div class="mb-3">
<label class="form-label">Nama</label>
<input type="text" name="name" class="form-control" value="<?php echo e($user['name']); ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Nombor Bilik</label>
<input type="text" name="room_number" class="form-control" value="<?php echo e($user['room_number']); ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Kursus</label>
<input type="text" name="course" class="form-control" value="<?php echo e($user['course']); ?>">
</div>

<div class="mb-3">
<label class="form-label">Semester</label>
<input type="text" name="semester" class="form-control" value="<?php echo e($user['semester']); ?>">
</div>

</div>

<div class="col-md-6">

<div class="mb-3">
<label class="form-label">Nombor Telefon</label>
<input type="text" name="phone_number" class="form-control" value="<?php echo e($user['phone_number']); ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Nama Waris</label>
<input type="text" name="guardian_name" class="form-control" value="<?php echo e($user['guardian_name']); ?>">
</div>

<div class="mb-3">
<label class="form-label">Alamat Waris</label>
<input type="text" name="guardian_address" class="form-control" value="<?php echo e($user['guardian_address']); ?>">
</div>

<div class="mb-3">
<label class="form-label">Nombor Telefon Waris</label>
<input type="text" name="guardian_phone" class="form-control" value="<?php echo e($user['guardian_phone']); ?>">
</div>

</div>
</div>

<div class="mb-3">
<label class="form-label">Asrama</label>
<input type="text" name="asrama" class="form-control" value="<?php echo e($user['asrama']); ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Aras</label>
<input type="text" name="aras" class="form-control" value="<?php echo e($user['aras']); ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Profile Picture</label>
<input type="file" name="profile_picture" class="form-control">
</div>

<button type="submit" class="btn btn-primary w-100">Kemaskini Maklumat</button>
<a href="index.php" class="btn btn-secondary w-100 mt-2">Kembali</a>

</form>
</div>
</div>
</body>
</html>