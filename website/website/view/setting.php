<?php
session_start();
require "db.php";

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Ambil data user saat ini
$stmt = $conn->prepare("SELECT username, no_hp, password, foto FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $username = trim($_POST['username']);
    $no_hp = trim($_POST['no_hp']);
    $password_baru = $_POST['password_baru'] ?? '';
    $konfirmasi_password = $_POST['konfirmasi_password'] ?? '';
    $password_saat_ini = $_POST['password_saat_ini'] ?? '';

    if (!password_verify($password_saat_ini, $user['password'])) {
        $error = "❌ Password saat ini salah!";
    } else {
        $foto_baru = $user['foto'];
        if (!empty($_FILES['foto']['name'])) {
            $target_dir = "../assets/";
            if (!is_dir($target_dir)) mkdir($target_dir);

            $nama_file = basename($_FILES['foto']['name']);
            $target_file = $target_dir . time() . "_" . $nama_file;
            $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            if (in_array($file_type, ['jpg', 'jpeg', 'png'])) {
                if ($_FILES['foto']['size'] <= 5 * 1024 * 1024) { // 5MB
                    if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                        $foto_baru = $target_file;
                    } else {
                        $error = " Gagal mengupload foto.";
                    }
                } else {
                    $error = " Gagal Ukuran foto melebihi 5MB.";
                }
            } else {
                $error = " Gagal Format foto harus JPG atau PNG.";
            }
        }

        if ($error === '') {
            if ($password_baru !== '') {
                if ($password_baru === $konfirmasi_password) {
                    $hashed_new = password_hash($password_baru, PASSWORD_DEFAULT);
                    $query = "UPDATE users SET username = ?, no_hp = ?, password = ?, foto = ? WHERE id = ?";
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("ssssi", $username, $no_hp, $hashed_new, $foto_baru, $user_id);
                } else {
                    $error = " Password baru dan konfirmasi tidak cocok!";
                }
            } else {
                // tanpa ganti password
                $query = "UPDATE users SET username = ?, no_hp = ?, foto = ? WHERE id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("sssi", $username, $no_hp, $foto_baru, $user_id);
            }

            if ($error === '' && $stmt->execute()) {
                $success = "Telah Profil berhasil diperbarui!";
                header("Location: setting.php?success=1");
                $_SESSION['username'] = $username;
            } elseif ($error === '') {
                $error = "Gagal Terjadi kesalahan saat memperbarui data.";
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profile</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      display: flex;
      background: #f6f8fa;
    }

    /* === SIDEBAR BARU === */
    .sidebar {
      width: 250px;
      height: 100vh;
      background: #2c3e50;
      color: #ecf0f1;
      position: fixed;
      top: 0;
      left: 0;
      padding-top: 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between; 
    }

    .sidebar h2 {
      text-align: center;
      margin-bottom: 30px;
    }

    .sidebar ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .sidebar ul li {
      margin: 10px 0;
    }

    .sidebar ul li a {
      text-decoration: none;
      color: #ecf0f1;
      display: block;
      padding: 15px 20px;
      width: 50%;
      background: #34495e;
      border-radius: 8px;
      transition: 0.3s;
      text-align: center;
    }

    .sidebar ul li a:hover {
      background: #1abc9c;
      transform: translateY(-2px);
    }

    .logout {
      margin-bottom: 30px; 
    }

    .logout ul li a {
      background: #c0392b;
      color: #fff;
    }

    .logout ul li a:hover {
      background: #e74c3c;
    }

    /* === KONTEN === */
    .content {
      margin-left: 250px;
      padding: 25px;
      width: calc(100% - 250px);
    }

    .header {
      background: #ecf0f1;
      padding: 15px;
      border-bottom: 1px solid #bdc3c7;
      border-radius: 8px;
    }

    .form-container {
      background: #fff;
      border-radius: 12px;
      padding: 30px;
      margin-top: 30px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      max-width: 700px;
    }

    input[type="text"],input[type="password"],input[type="tel"],input[type="file"] {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      width: 100%;
    }

    .btn {
      background: #27ae60;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
    }

    .profile-section {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-bottom: 20px;
    }

    .profile-section img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid #ccc;
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      font-weight: bold;
      margin-bottom: 5px;
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <div>
      <h2>Calori</h2>
      <ul>
        <center>
          <li><a href="home.php">Home</a></li>
          <li><a href="Calori.php">Calori</a></li>
          <li><a href="food.php">Food</a></li>
          <li><a href="setting.php">Edit Profile</a></li>
        </center>
      </ul>
    </div>
    <div class="logout">
      <ul><center><li><a href="login.php">Logout</a></li></center></ul>
    </div>
  </div>

  <div class="content">
    <div class="header">
      <h1>Setting Akun</h1>
    </div>

    <div class="form-container">
      <?php if ($error): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
      <?php if ($success): ?><p style="color:green;"><?= htmlspecialchars($success) ?></p><?php endif; ?>

      <form action="" method="POST" enctype="multipart/form-data">
        <div class="profile-section">
          <img src="<?= htmlspecialchars($user['foto'] ?: 'profile.jpg') ?>" id="preview" alt="Foto Profil">
          <div>
            <label for="foto">Ganti Foto Profil</label>
            <input type="file" id="foto" name="foto" accept="image/*" onchange="previewImage(event)">
            <small>JPEG, PNG di bawah 5MB</small>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>">
          </div>
          <div class="form-group">
            <label>No HP</label>
            <input type="tel" name="no_hp" value="<?= htmlspecialchars($user['no_hp'] ?? '') ?>">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Password Baru</label>
            <input type="password" name="password_baru" placeholder="Kosongkan jika tidak ingin ganti">
          </div>
          <div class="form-group">
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="konfirmasi_password" placeholder="Ulangi password baru">
          </div>
        </div>

        <div class="form-group">
          <label>Password Saat Ini</label>
          <input type="password" name="password_saat_ini" placeholder="Masukkan password untuk konfirmasi" required>
        </div>

        <button type="submit" class="btn">Simpan</button>
      </form>
    </div>
  </div>

  <script>
      function previewImage(event) {
        const imgPreview = document.getElementById('preview');
        imgPreview.src = URL.createObjectURL(event.target.files[0]);
    }
  </script>
</body>
</html>
