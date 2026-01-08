<?php
session_start();

include 'connection.php';

$_SESSION['user_full_name'] = '';

if (isset($_SESSION['user_email'])) {
  $user_email = $_SESSION['user_email'];

  if (isset($conn)) {
    $query = "SELECT full_name FROM accounts WHERE email = ?";
    $stmt = $conn->prepare($query);
    if ($stmt) {
      $stmt->bind_param("s", $user_email);
      $stmt->execute();
      $result = $stmt->get_result();
      $user_data = $result->fetch_assoc();

      if ($user_data && isset($user_data['full_name'])) {
        $_SESSION['user_full_name'] = $user_data['full_name'];
      }
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Aciana Airways</title>
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f9ff;
      color: #003366;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      margin: 0;
      padding: 0;
      scroll-behavior: smooth;
    }

    header {
      background-color: #0066cc;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
    }

    .logo {
      font-size: 1.8rem;
      font-weight: bold;
    }

    nav a,
    nav span {
      color: #ffffff;
      text-decoration: none;
      margin-left: 1.5rem;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    nav a:hover {
      color: #ffdd00;
    }

    .hero {
      background: linear-gradient(rgba(0,40,80,0.6), rgba(0,40,80,0.6)), url('https://wallpaperaccess.com/full/878641.jpg') center/cover no-repeat;
      color: #fff;
      padding: 5rem 2rem;
      text-align: center;
    }

    .btn {
      background-color: #ffdd00;
      padding: 0.75rem 1.5rem;
      color: #003366;
      text-decoration: none;
      font-weight: bold;
      border-radius: 8px;
      margin-top: 1rem;
      display: inline-block;
      transition: background-color 0.3s ease;
    }

    .btn:hover {
      background-color: #ffcc00;
    }

    .logout-button-container {
      position: fixed;
      bottom: 20px;
      right: 20px;
      z-index: 9999;
    }

    .logout-button {
      background-color: #ffdd00;
      padding: 0.75rem 1.5rem;
      color: #003366;
      text-decoration: none;
      font-weight: bold;
      border-radius: 8px;
      display: inline-block;
      transition: background-color 0.3s ease;
    }

    .logout-button:hover {
      background-color: #ffcc00;
    }

    .featured {
      padding: 2rem;
      background-color: #ffffff;
    }

    .featured h2 {
      text-align: center;
      color: #003366;
      margin-bottom: 1.5rem;
    }

    .cards {
      display: grid;
      gap: 1.5rem;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    }

    .card {
      background-color: #e6f0ff;
      border-radius: 10px;
      overflow: hidden;
      text-align: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .card h3 {
      color: #0055aa;
      margin-top: 0.5rem;
    }

    .scroll-extra {
      padding: 3rem 2rem;
      background-color: #f0f8ff;
    }

    .scroll-extra h3 {
      color: #003366;
      text-align: center;
      font-size: 1.8rem;
      margin-bottom: 2rem;
    }

    .info-box {
      background-color: #ffffff;
      padding: 1rem;
      margin-bottom: 1rem;
      border-left: 5px solid #0055aa;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    .scroll-extra img {
      width: 100%;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .image-gallery {
      display: grid;
      gap: 1.5rem;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      margin-top: 2rem;
    }

    footer {
      background-color: #003366;
      color: #e0e0e0;
      padding: 3rem 2rem;
      font-size: 0.9rem;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 2rem;
    }

    .footer-grid h4 {
      color: #ffdd00;
      margin-bottom: 0.5rem;
    }

    .footer-grid p {
      margin: 0.3rem 0;
    }

    .social-icons {
      display: flex;
      gap: 1rem;
      margin-top: 0.5rem;
    }

    .social-icons img {
      width: 24px;
      height: 24px;
    }

    .copy {
      text-align: center;
      margin-top: 2rem;
      font-size: 0.85rem;
      color: #cccccc;
    }
  </style>
</head>
<body>

  <header data-aos="fade-down">
    <div class="logo">Aciana Airways</div>
    <nav>
      <a href="index.php">Home</a>
      <a href="destinations.html">Destinations</a>
      <a href="deals.php">Deals</a>
      <?php if ($_SESSION['user_full_name']): ?>
        <span>Welcome, <?= htmlspecialchars($_SESSION['user_full_name']) ?></span>
      <?php else: ?>
        <a href="login.php">Login</a>
      <?php endif; ?>
    </nav>
  </header>

  <section class="hero" data-aos="fade-up">
    <h1>Explore the Philippines in Style</h1>
    <p>Fly with comfort to Palawan, Cebu, Siargao & more!</p>
    <a href="destinations.html" class="btn">Browse Destinations</a>
    <a href="book.php" class="btn" style="margin-left: 1rem;">Let's Get Started!</a>
  </section>

  <section class="featured" data-aos="fade-up">
    <h2>Top Picks</h2>
    <div class="cards">
      <!-- Top Picks Cards -->
      <div class="card" data-aos="zoom-in">
        <img
          src="https://www.roadaffair.com/wp-content/uploads/2019/10/aerial-view-night-makati-manila-philippines-shutterstock_521867962.jpg"
          alt="Manila">
        <h3>Manila</h3>
        <p>Historic capital, shopping & nightlife</p>
      </div>
      <div class="card" data-aos="zoom-in">
        <img src="https://wanderlass.com/wp-content/uploads/2020/01/AdobeStock_274617425-2048x1367.jpeg" alt="Siargao">
        <h3>Siargao</h3>
        <p>Surfing paradise with pristine beaches</p>
      </div>
      <div class="card" data-aos="zoom-in">
        <img src="https://wallpaperaccess.com/full/1857258.png" alt="Palawan">
        <h3>Palawan</h3>
        <p>Crystal clear lagoons and limestone cliffs</p>
      </div>
      <div class="card" data-aos="zoom-in">
        <img src="https://www.nopostcode.com/wp-content/uploads/2021/09/Aguinid-Falls-6-1024x682.jpg" alt="Cebu">
        <h3>Cebu</h3>
        <p>Beaches, culture, and whale sharks</p>
      </div>
    </div>
  </section>

  <section class="scroll-extra" data-aos="fade-up">
    <h3>Experience Aciana Hospitality</h3>
    <div class="info-box" data-aos="fade-right">
      <p><strong>Friendly Crew:</strong> Enjoy world-class Filipino hospitality from takeoff to landing.</p>
    </div>
    <div class="info-box" data-aos="fade-right">
      <p><strong>Comfort First:</strong> Clean cabins, relaxing ambiance, and personalized attention.</p>
    </div>
    <div class="info-box" data-aos="fade-right">
      <p><strong>Family Ready:</strong> Priority boarding and special assistance for families & seniors.</p>
    </div>

    <div class="image-gallery">
      <img src="https://www.designtagebuch.de/wp-content/uploads/mediathek/2017/02/air-canada-new-uniform-6.jpg"
        alt="In-flight service" data-aos="fade-up">
      <img
        src="https://cdn.cpdonline.co.uk/wp-content/uploads/2022/08/23121328/Flight-attendant-working-unsocial-hours.jpg"
        alt="Smiling flight attendant" data-aos="fade-up">
      <img src="https://images.unsplash.com/photo-1529070538774-1843cb3265df" alt="Passengers enjoying flight"
        data-aos="fade-up">
    </div>
  </section>

  <footer data-aos="fade-up">
    <div class="footer-grid">
      <div>
        <h4>About Us</h4>
        <p>Aciana Airways is a proudly Filipino carrier offering safe, affordable, and friendly air travel across key
          domestic destinations.</p>
      </div>
      <div>
        <h4>Destinations</h4>
        <p>Manila</p>
        <p>Palawan</p>
        <p>Siargao</p>
        <p>Cebu</p>
      </div>
      <div>
        <h4>Support</h4>
        <p>Help Center</p>
        <p>Booking Assistance</p>
        <p>Travel Policies</p>
        <p>Contact Us</p>
      </div>
      <div>
        <h4>Follow Us</h4>
        <div class="social-icons">
          <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook">
          <img src="https://cdn-icons-png.flaticon.com/512/733/733558.png" alt="Twitter">
          <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="Instagram">
          <img src="https://cdn-icons-png.flaticon.com/512/733/733553.png" alt="YouTube">
        </div>
      </div>
    </div>
    <div class="copy">&copy; 2025 Aciana Airways – All Rights Reserved.</div>
  </footer>

  <?php if ($_SESSION['user_full_name']): ?>
    <div class="logout-button-container">
      <a class="logout-button" href="logout.php">Logout</a>
    </div>
  <?php endif; ?>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>AOS.init({ duration: 1000, once: true });</script>
</body>

</html>