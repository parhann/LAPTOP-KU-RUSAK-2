<?php
$consumer_key = "ba188b45c0c1429d8de56ffbb67eadf3";
$consumer_secret = "770f482e2bc942a1bef15d84b66ba423";

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$max_results = 20;
$start = ($page - 1) * $max_results;

if (!empty($search)) {
    $oauth_params = [
        'oauth_consumer_key' => $consumer_key,
        'oauth_nonce' =>md5(uniqid(rand(), true)),
        'oauth_signature_method' => 'HMAC-SHA1',
        'oauth_timestamp' => time(),
        'oauth_version' => '1.0',
        'method' => 'foods.search',
        'format' => 'json',
        'search_expression' => $search,
        'max_results' => $max_results,
        'start' => $start
    ];

    $base_url = "https://platform.fatsecret.com/rest/server.api";
    ksort($oauth_params);
    $base_string = "GET&" . rawurlencode($base_url) . "&" . rawurlencode(http_build_query($oauth_params, '', '&', PHP_QUERY_RFC3986));
    $signing_key = rawurlencode($consumer_secret) . "&";
    $oauth_signature = base64_encode(hash_hmac('sha1', $base_string, $signing_key, true));
    $oauth_params['oauth_signature'] = $oauth_signature;

    $url = $base_url . "?" . http_build_query($oauth_params);
    $response = @file_get_contents($url);
    $result = json_decode($response, true);
    $foods = $result["foods"]["food"] ?? [];
} else {
    $foods = [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Food Dashboard</title>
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
      margin-bottom: 20px;
    }

    form {
      display: flex;
      gap: 10px;
      margin-bottom: 20px;
    }

    input[type="text"] {
      flex: 1;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
    }

    button {
      background: #1abc9c;
      color: #fff;
      border: none;
      border-radius: 6px;
      padding: 10px 20px;
      cursor: pointer;
      font-weight: bold;
    }

    button:hover {
      background: #16a085;
    }

    .card-list {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .card {
      background: #ffffff;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      padding: 20px;
    }

    .card h3 {
      margin: 0 0 8px;
      color: #2c3e50;
    }

    .card p {
      margin: 0;
      color: #555;
    }

    .pagination {
      margin-top: 20px;
      text-align: center;
    }

    .pagination a {
      padding: 8px 12px;
      background: #34495e;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      margin: 0 5px;
      transition: 0.3s;
    }

    .pagination a:hover {
      background: #1abc9c;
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
      <h1>Food Search</h1>
    </div>

    <form method="GET">
      <input type="text" name="search" placeholder="Cari makanan..." value="<?= htmlspecialchars($search) ?>">
      <button type="submit">Cari</button>
    </form>

    <div class="card-list">
      <?php if (empty($foods)): ?>
        <p>Silakan masukkan nama makanan/minuman di kolom pencarian.</p>
      <?php else: ?>
        <?php foreach ($foods as $food): ?>
          <div class="card">
            <h3><?= htmlspecialchars($food['food_name']) ?></h3>
            <p><?= htmlspecialchars($food['food_description'] ?? '-') ?></p>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="pagination">
      <?php if ($page > 1): ?>
        <a href="?search=<?= urlencode($search) ?>&page=<?= $page - 1 ?>">← Sebelumnya</a>
      <?php endif; ?>
      <?php if (count($foods) >= $max_results): ?>
        <a href="?search=<?= urlencode($search) ?>&page=<?= $page + 1 ?>">Berikutnya →</a>
      <?php endif; ?>
    </div>

  </div>
</body>
</html>
