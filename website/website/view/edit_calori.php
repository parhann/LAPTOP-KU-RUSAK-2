<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$query = $conn->query("SELECT * FROM calorie_tracker WHERE id=$id AND user_id=$user_id");
$data = $query->fetch_assoc();

if (isset($_POST['update'])) {
  $bb = $_POST['bb'];
  $tb = $_POST['tb'];
  $kalori_hari_ini = $_POST['kalori_hari'];

  $conn->query("UPDATE calorie_tracker SET bb='$bb', tb='$tb', kalori_hari_ini='$kalori_hari_ini' WHERE id=$id AND user_id=$user_id");
  header("Location: calori.php");
  exit;
}
?>
<form method="post">
  <h2>Edit Data Kalori</h2>
  <input type="number" name="bb" value="<?= $data['bb'] ?>" required><br>
  <input type="number" name="tb" value="<?= $data['tb'] ?>" required><br>
  <input type="number" name="kalori_hari" value="<?= $data['kalori_hari_ini'] ?>" required><br>
  <button type="submit" name="update">Update</button>
</form>
