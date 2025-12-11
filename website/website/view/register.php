<?php
session_start();
include "db.php";

$errors = "";
$success = "";
if($_SERVER['REQUEST_METHOD'] === "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    // Validasi form
    if (empty($username) || empty($password) || empty($password_confirm)) {
        $error = "Semua kolom wajib diisi!";
    } elseif ($password !== $password_confirm) {
        $error = "Password dan konfirmasi tidak cocok!";
    } else {
        // Cek apakah username sudah digunakan
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username sudah terdaftar!";
        } else {
            // Hash password sebelum disimpan
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Masukkan data ke database
            $insert = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $insert->bind_param("ss", $username, $hashed_password);

            if ($insert->execute()) {
                $success = "✅ Registrasi berhasil! Silakan login.";
            } else {
                $error = "Terjadi kesalahan saat menyimpan data.";
            }

            $insert->close();
        }

        $stmt->close();
    }
}
?>
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="max-w-md mx-auto mt-10 p-10 bg-white rounded-xl shadow border">
    <?php if ($errors): ?>
        <p class="text-red-500 mb-4"><?= htmlspecialchars($error) ?></p>
    <?php elseif ($success): ?>
        <p class="text-green-600 mb-4"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>
        <h2 class="text-2xl font-bold mb-2 text-center">Silahkan Register</h2>
    <p class="text-gray-500 text-sm text-center mb-6">silahkan isi form</p>
        <form method="POST" class="space-y-4">
            <input type="text" name="username" placeholder="Username" required 
                    class="w-full p-2 border rounded-md">
            
            <input type="password" name="password" placeholder="Password" required 
                    class="w-full p-2 border rounded-md">
            
            <input type="password" name="password_confirm" placeholder="Ulang Password" required 
                    class="w-full p-2 border rounded-md">
            
            <button type="submit" name="register" 
                    class="w-full bg-black text-white py-2 rounded-md hover:bg-gray-800">
                Register
            </button>
            
            <p class="text-center">Sudah punya akun? 
                <a href="login.php" class="text-blue-600 hover:underline">Login</a>
            </p>
        </form>
    </div>
</body>
</html>
