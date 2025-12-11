<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Calculator</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      display: flex;
    }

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

    .content {
      margin-left: 250px;
      padding: 20px;
      width: 100%;
      background: #f8f9fa;
      min-height: 100vh;
    }

    .header {
      background: #ecf0f1;
      padding: 15px;
      border-bottom: 1px solid #bdc3c7;
      border-radius: 8px;
    }

    .form-container {
      margin-top: 30px;
      background: #ffffff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      max-width: 500px;
    }

    label {
      font-weight: bold;
      display: block;
      margin-top: 10px;
      margin-bottom: 5px;
    }

    input, select, button {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 15px;
    }

    button {
      background: #1abc9c;
      color: #fff;
      border: none;
      cursor: pointer;
      font-weight: bold;
    }

    button:hover {
      background: #16a085;
    }

    .result {
      margin-top: 20px;
      padding: 15px;
      background: #e8f8f5;
      border-radius: 8px;
      border: 1px solid #1abc9c;
      font-weight: bold;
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
      <ul>
        <center>
          <li><a href="login.php">Logout</a></li>
        </center>
      </ul>
    </div>
  </div>

    <div class="content">
      <div class="header">
        <h1>Calori Calculator</h1>
      </div>

    <div class="form-container">
      <form method="POST" action="">
        <label>Jenis Kelamin:</label>
        <select name="gender" required>
          <option value="">Pilih...</option>
          <option value="male" <?= isset($_POST['gender']) && $_POST['gender']=='male' ? 'selected' : '' ?>>Pria</option>
          <option value="female" <?= isset($_POST['gender']) && $_POST['gender']=='female' ? 'selected' : '' ?>>Wanita</option>
        </select>

        <label>Usia (tahun):</label>
        <input type="number" name="age" value="<?= $_POST['age'] ?? '' ?>" required>

        <label>Tinggi Badan (cm):</label>
        <input type="number" name="height" value="<?= $_POST['height'] ?? '' ?>" required>

        <label>Berat Badan (kg):</label>
        <input type="number" name="weight" value="<?= $_POST['weight'] ?? '' ?>" required>

        <label>Aktivitas Harian:</label>
        <select name="activity" required>
          <option value="1.2" <?= isset($_POST['activity']) && $_POST['activity']=='1.2' ? 'selected' : '' ?>>Tidak aktif</option>
          <option value="1.375" <?= isset($_POST['activity']) && $_POST['activity']=='1.375' ? 'selected' : '' ?>>Sedikit aktif (1-3x/minggu)</option>
          <option value="1.55" <?= isset($_POST['activity']) && $_POST['activity']=='1.55' ? 'selected' : '' ?>>Cukup aktif (3-5x/minggu)</option>
          <option value="1.9" <?= isset($_POST['activity']) && $_POST['activity']=='1.9' ? 'selected' : '' ?>>Sangat aktif</option>
        </select>

        <button type="submit" name="calculate">Hitung Kalori</button>
      </form>

      <?php
      if (isset($_POST['calculate'])) {
        $gender = $_POST['gender'];
        $age = floatval($_POST['age']);
        $height = floatval($_POST['height']);
        $weight = floatval($_POST['weight']);
        $activity = floatval($_POST['activity']);

        if ($gender == 'male') {
          $BMR = 10 * $weight + 6.25 * $height - 5 * $age + 5;
        } else {
          $BMR = 10 * $weight + 6.25 * $height - 5 * $age - 161;
        }

        $TDEE = $BMR * $activity;
        $cut = $TDEE - 500;
        $bulk = $TDEE + 500;

        // 🔹 Tambahan: Kalori per minggu
        $weekly_normal = $TDEE * 7;
        $weekly_cut = $cut * 7;
        $weekly_bulk = $bulk * 7;

        echo "<div class='result'>
          <b>BMR:</b> " . number_format($BMR, 2) . " kalori/hari<br>
          <b>TDEE:</b> " . number_format($TDEE, 2) . " kalori/hari<br><br>

          Jika ingin <b>turun berat badan</b>: <b>" . number_format($cut, 0) . " kalori/hari</b><br>
          Jika ingin <b>naik berat badan</b>: <b>" . number_format($bulk, 0) . " kalori/hari</b><br><hr>

          <b>Kalori Mingguan (Normal):</b> " . number_format($weekly_normal, 0) . " kal/minggu<br>
          <b>Kalori Mingguan untuk Turun:</b> " . number_format($weekly_cut, 0) . " kal/minggu<br>
          <b>Kalori Mingguan untuk Naik:</b> " . number_format($weekly_bulk, 0) . " kal/minggu
        </div>";
      }
      ?>
  </div>
  <h3>Untuk Cara Menghitung Calori</h3>
  <a>Untuk laki-laki: (88,4 + 13,4 x Berat Badan ) + (4,8 x Tinggi Badan) - (5,68 x Usia)<br>
Untuk wanita: (447,6 + 9,25 x Berat Badan) + (3,10 x Tinggi Badan) - (4,33 x Usia)
    </div>
</body>
</html>
