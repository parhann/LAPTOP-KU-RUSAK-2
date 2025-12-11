<?php
// index.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fotrack</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", Arial, sans-serif;
    }

    body {
      background-color: #fff;
      color: #111;
      overflow-x: hidden;
    }

    /* ===== HEADER ===== */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 60px;
      background: #fff;
      border-bottom: 1px solid #eee;
    }


        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            height: 30px;
        }

    .logo-circle {
      width: 28px;
      height: 28px;
      background-color: #00a651;
      border-radius: 50%;
      position: relative;
    }

    .logo-text {
      color: #00a651;
      font-size: 18px;
      font-weight: 600;
    }

    nav ul {
      display: flex;
      list-style: none;
      gap: 40px;
    }

    nav a {
      text-decoration: none;
      color: #111;
      font-weight: 500;
      transition: 0.3s;
    }

    nav a:hover {
      color: #00a651;
    }

    /* ===== HERO ===== */
    .hero {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 80px 100px;
      min-height: 80vh;
      background-color: #fff;
    }

    .hero-text {
      max-width: 500px;
    }

    .hero-text h1 {
      font-size: 40px;
      font-weight: 700;
      line-height: 1.3;
      margin-bottom: 20px;
    }

    .hero-text h1 span {
      color: #00a651;
    }

    .hero-text p {
      font-size: 16px;
      line-height: 1.6;
      color: #444;
    }

    .hero-buttons {
      margin-top: 30px;
    }

    .btn-primary {
      background-color: #00a651;
      color: white;
      padding: 12px 28px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
      transition: 0.3s;
      display: inline-block;
    }

    .btn-primary:hover {
      background-color: #008c4b;
    }

    .link-login {
      display: block;
      margin-top: 12px;
      font-size: 15px;
      color: #111;
      text-decoration: none;
    }

    .link-login strong {
      color: #111;
    }

    .link-login:hover {
      text-decoration: underline;
    }

    .hero-placeholder {
      width: 340px;
      height: 480px;
      background-color: #00a651;
      border-radius: 24px;
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
      font-weight: 600;
      font-size: 20px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 900px) {
      header {
        flex-direction: column;
        gap: 10px;
      }

      nav ul {
        gap: 20px;
      }

      .hero {
        flex-direction: column;
        text-align: center;
        padding: 60px 20px;
      }

      .hero-text {
        max-width: 100%;
      }
      .hero-image {
      margin-top: 40px;
      }

      .hero-placeholder {
        margin-top: 50px;
        width: 260px;
        height: 380px;
      }
      .hero-placeholder {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 400px; /* tinggi area hero */
}

.hero-placeholder img {
  width: 250px;        /* atur ukuran sesuai kebutuhan */
  height: 400px;
  border-radius: 25px; /* sudut tumpul */
  object-fit: cover;   /* biar gambar tidak gepeng */
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15); 
}
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">
        <img src="logo.png" alt="logo"> 
        <h3 style="color:#00a651;">Calori Track</h3>
    </div>
    <nav>
      <ul>
        <!-- <li><a href="#">Makanan</a></li>
        <li><a href="#">Aplikasi Penurunan Berat Badan</a></li>
        <li><a href="#">API Nutrisi</a></li>
      </ul> -->
    </nav>
  </header>

  <section class="hero">
    <div class="hero-text">
      <h1>Menghitung <span> Berat Badan</span> Melalui Website Ini</h1>
      <p>Dengan dukungan data nutrisi, kami menghadirkan penghitung kalori yang membantu pengguna mengatur pola makan dan mencapai target kesehatan mereka secara efisien.</p>
      <div class="hero-buttons">
        <a href="login.php" class="btn-primary">Mulai Menghitung Calori</a>
      </div>
    </div>

    <div class="hero-placeholder">
      <img src="download (22).jpg" >
    </div>
  </section>

</body>
</html>
