<?php
session_start();
require "db.php";

$errors = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Isi username & password!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // 4️⃣ Verifikasi password
    if (password_verify($password, $user['password'])) {
      // ✅ Login berhasil
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['username'] = $user['username'];

      echo "✅ Login berhasil! Selamat datang, " . htmlspecialchars($user['username']);
      // redirect ke dashboard, misalnya:
      header("Location: home.php");
      exit;
    } else {
      $errors =  "❌ Password salah.";
    }
  } else {
    $errors =  "❌ Username tidak ditemukan.";
  }

  $stmt->close();
}
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-sm">
    <h2 class="text-2xl font-bold mb-2 text-center">Silahkan Masuk Login</h2>
    <p class="text-gray-500 text-sm text-center mb-6">silahkan isi form</p>

    <?php if ($errors): ?>
      <p class="text-red-500 text-sm mb-4"><?= htmlspecialchars($errors) ?></p>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <input type="text" name="username" placeholder="Username"
             class="w-full p-2 border rounded-md" required>
      <input type="password" name="password" placeholder="Password"
             class="w-full p-2 border rounded-md" required>
      <button type="submit" class="w-full p-2 bg-blue-600 text-white rounded-md">Login</button>
    </form>

    <p class="mt-4 text-center text-sm">
      Belum punya akun? <a href="register.php" class="text-blue-600">Sign Up</a>
    </p>
  </div>
</body>
</html>
