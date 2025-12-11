<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['add'])) {
  $bb = $_POST['bb'];
  $tb = $_POST['tb'];
  $kalori_hari_ini = $_POST['kalori_hari'];

  $result = $conn->query("SELECT SUM(kalori_hari_ini) AS total FROM calorie_tracker WHERE user_id = $user_id");
  $row = $result->fetch_assoc();
  $kalori_keseluruhan = ($row['total'] ?? 0) + $kalori_hari_ini;

  $conn->query("INSERT INTO calorie_tracker (user_id, bb, tb, kalori_hari_ini, kalori_keseluruhan)
                VALUES ($user_id, '$bb', '$tb', '$kalori_hari_ini', '$kalori_keseluruhan')");
  header("Location: home.php");
  exit;
}

if (isset($_POST['update'])) {
  $id = $_POST['id'];
  $bb = $_POST['bb'];
  $tb = $_POST['tb'];
  $kalori_hari_ini = $_POST['kalori_hari'];

  $conn->query("UPDATE calorie_tracker 
                SET bb='$bb', tb='$tb', kalori_hari_ini='$kalori_hari_ini' 
                WHERE id=$id AND user_id=$user_id");

  $result = $conn->query("SELECT SUM(kalori_hari_ini) AS total FROM calorie_tracker WHERE user_id = $user_id");
  $total_kalori = $result->fetch_assoc()['total'] ?? 0;

  $conn->query("UPDATE calorie_tracker 
                SET kalori_keseluruhan=$total_kalori 
                WHERE user_id=$user_id");

  header("Location: home.php");
  exit;
}

if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  $conn->query("DELETE FROM calorie_tracker WHERE id=$id AND user_id=$user_id");

  $result = $conn->query("SELECT SUM(kalori_hari_ini) AS total FROM calorie_tracker WHERE user_id = $user_id");
  $total_kalori = $result->fetch_assoc()['total'] ?? 0;
  $conn->query("UPDATE calorie_tracker SET kalori_keseluruhan=$total_kalori WHERE user_id=$user_id");

  header("Location: home.php");
  exit;
}

$data = $conn->query("SELECT * FROM calorie_tracker WHERE user_id = $user_id ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home Screen</title>
<style>
  body { margin: 0; font-family: Arial, sans-serif; display: flex; }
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
    flex-direction:
    column;
    justify-content:
    space-between;
    }
  .sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
  }
  .sidebar ul {
    list-style: none;
    padding: 0;
    margin: 0; }
  .sidebar ul li { margin: 10px 0; }
  .sidebar ul li a { text-decoration: none; color: #ecf0f1; display: block; padding: 15px 20px; width: 50%; background: #34495e; border-radius: 8px; transition: 0.3s; text-align: center; }
  .sidebar ul li a:hover { background: #1abc9c; transform: translateY(-2px); }
  .logout { margin-bottom: 30px; }
  .logout ul li a { background: #c0392b; color: #fff; }
  .logout ul li a:hover { background: #e74c3c; }
  .content { margin-left: 250px; padding: 20px; width: 100%; }
  .header { background: #ecf0f1; padding: 15px; border-bottom: 1px solid #bdc3c7; }
  table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
  th, td { padding: 12px 15px; text-align: center; border-bottom: 1px solid #ddd; }
  th { background-color: #1abc9c; color: white; }
  tr:hover { background-color: #f2f2f2; }

  .action-btn {
    padding: 8px 15px;
    border: none;
    border-radius: 6px;
    color: white;
    font-size: 14px;
    cursor: pointer;
    margin: 2px;
    transition: 0.3s;
  }

  .edit-btn { background: #3498db; }
  .edit-btn:hover { background: #2980b9; }
  .delete-btn { background: #e74c3c; }
  .delete-btn:hover { background: #c0392b; }

  .input-btn {
    margin-top: 20px;
    padding: 12px 25px;
    background: #1abc9c;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    transition: 0.3s;
  }
  .input-btn:hover { background: #16a085; }

  .popup { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); justify-content: center; align-items: center; }
  .popup-content { background: white; padding: 30px; border-radius: 12px; width: 350px; box-shadow: 0 5px 20px rgba(0,0,0,0.2); animation: fadeIn 0.3s ease; }
  @keyframes fadeIn { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
  .popup-content h2 { margin-top: 0; color: #1abc9c; text-align: center; }
  .popup-content input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 6px; border: 1px solid #ccc; }
  .popup-content button { width: 100%; padding: 10px; border: none; border-radius: 6px; background: #1abc9c; color: white; cursor: pointer; font-size: 15px; margin-top: 10px; }
  .popup-content button:hover { background: #16a085; }
  .close-btn { background: #e74c3c !important; margin-top: 5px; }
  .close-btn:hover { background: #c0392b !important; }
</style>
</head>
<body>

<div class="sidebar">
  <div>
    <h2>Calori</h2>
    <ul><center>
      <li><a href="home.php">Home</a></li>
      <li><a href="calori.php">Calori</a></li>
      <li><a href="food.php">Food</a></li>
      <li><a href="setting.php">Edit Profile</a></li>
    </center></ul>
  </div>
  <div class="logout">
    <ul><center><li><a href="login.php">Logout</a></li></center></ul>
  </div>
</div>

<div class="content">
  <div class="header"><h1>Home Screen</h1></div>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>BB (kg)</th>
        <th>TB (cm)</th>
        <th>Kalori</th>
        <th>Kalori Keseluruhan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      while ($row = $data->fetch_assoc()) {
        echo "<tr>
          <td>{$no}</td>
          <td>{$row['bb']}</td>
          <td>{$row['tb']}</td>
          <td>{$row['kalori_hari_ini']} kcal</td>
          <td>{$row['kalori_keseluruhan']} kcal</td>
          <td>
            <button class='action-btn edit-btn' onclick='openEditPopup({$row['id']}, {$row['bb']}, {$row['tb']}, {$row['kalori_hari_ini']})'>Edit</button>
            <a href='home.php?delete={$row['id']}' onclick='return confirm(\"Hapus data ini?\")'>
              <button class='action-btn delete-btn'>Hapus</button>
            </a>
          </td>
        </tr>";
        $no++;
      }
      ?>
    </tbody>
  </table>

  <button class="input-btn" onclick="openPopup()">+ Input Data</button>
</div>

<!-- Popup Tambah -->
<div class="popup" id="popup">
  <div class="popup-content">
    <h2>Input Data Kalori</h2>
    <form method="post">
      <input type="number" name="bb" placeholder="Berat Badan (kg)" required>
      <input type="number" name="tb" placeholder="Tinggi Badan (cm)" required>
      <input type="number" name="kalori_hari" placeholder="Kalori Hari Ini (kcal)" required>
      <button type="submit" name="add">Simpan</button>
      <button type="button" class="close-btn" onclick="closePopup()">Batal</button>
    </form>
  </div>
</div>

<!-- Popup Edit -->
<div class="popup" id="editPopup">
  <div class="popup-content">
    <h2>Edit Data Kalori</h2>
    <form method="post">
      <input type="hidden" name="id" id="editId">
      <input type="number" name="bb" id="editBb" placeholder="Berat Badan (kg)" required>
      <input type="number" name="tb" id="editTb" placeholder="Tinggi Badan (cm)" required>
      <input type="number" name="kalori_hari" id="editKalori" placeholder="Kalori Hari Ini (kcal)" required>
      <button type="submit" name="update">Update</button>
      <button type="button" class="close-btn" onclick="closeEditPopup()">Batal</button>
    </form>
  </div>
</div>

<script>
function openPopup() { document.getElementById("popup").style.display = "flex"; }
function closePopup() { document.getElementById("popup").style.display = "none"; }

function openEditPopup(id, bb, tb, kalori) {
  document.getElementById("editId").value = id;
  document.getElementById("editBb").value = bb;
  document.getElementById("editTb").value = tb;
  document.getElementById("editKalori").value = kalori;
  document.getElementById("editPopup").style.display = "flex";
}
function closeEditPopup() { document.getElementById("editPopup").style.display = "none"; }
</script>
</body>
</html>
