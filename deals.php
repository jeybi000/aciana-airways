<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Deals | Aciana Airways</title>
  <style>
    body {
      background-color: #f0f8ff;
      color: #0a2342;
      font-family: -apple-system, BlinkMacSystemFont, "San Francisco", "Helvetica Neue", sans-serif;
      margin: 0;
      padding: 0;
      scroll-behavior: smooth;
    }

    header {
      background-color: #0077cc;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .logo {
      font-size: 1.8rem;
      font-weight: bold;
      animation: slideDown 1s ease;
    }

    nav a {
      color: #e0f2ff;
      text-decoration: none;
      margin-left: 1.5rem;
      font-weight: 500;
    }

    nav a:hover {
      text-decoration: underline;
    }

    .page {
      padding: 3rem 2rem;
      max-width: 1100px;
      margin: auto;
    }

    h2 {
      font-size: 2.5rem;
      color: #005fa3;
      text-align: center;
      margin-bottom: 2rem;
      animation: fadeIn 1s ease-in;
    }

    .deals {
      display: grid;
      gap: 1.5rem;
      animation: fadeIn 1.2s ease-in;
    }

    .deal-panel {
      background-color: #ffffff;
      padding: 1.5rem;
      border-left: 6px solid #0077cc;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 119, 204, 0.15);
      transition: transform 0.3s ease;
      position: relative;
    }

    .deal-panel:hover {
      transform: scale(1.03);
    }

    .deal-panel strong {
      font-size: 1.3rem;
      color: #005fa3;
      display: block;
      margin-bottom: 0.5rem;
    }

    .deal-panel .book-btn {
      background-color: #0077cc;
      color: white;
      padding: 0.4rem 0.9rem;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      position: absolute;
      right: 1.2rem;
      bottom: 1rem;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .deal-panel .book-btn:hover {
      background-color: #005fa3;
    }

    .scroll-extra {
      margin-top: 3rem;
      animation: fadeInUp 1.5s ease-in;
    }

    .scroll-extra h3 {
      font-size: 1.6rem;
      color: #005fa3;
      margin-bottom: 1rem;
    }

    .info-box {
      background-color: #e6f3ff;
      padding: 1rem 1.2rem;
      margin-bottom: 1rem;
      border-left: 4px solid #0077cc;
      border-radius: 8px;
      font-size: 1rem;
    }

    .comments-section {
      margin-top: 4rem;
      background-color: #e6f3ff;
      padding: 2rem;
      border-radius: 10px;
      animation: fadeIn 1s ease-in;
    }

    .comments-section h3 {
      text-align: center;
      font-size: 1.6rem;
      color: #005fa3;
      margin-bottom: 1.5rem;
    }

    .comments {
      display: grid;
      gap: 1.2rem;
    }

    .comment-panel {
      background-color: #ffffff;
      padding: 1rem 1.5rem;
      border-left: 4px solid #0077cc;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    }

    .comment-panel p {
      font-style: italic;
      margin-bottom: 0.5rem;
    }

    .comment-panel .user {
      font-weight: bold;
      color: #005fa3;
      text-align: right;
    }

    footer {
      background-color: #003d66;
      color: #cce7ff;
      padding: 2rem;
      margin-top: 4rem;
    }

    .footer-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 2rem;
      max-width: 1100px;
      margin: auto;
    }

    .footer-grid h4 {
      margin-bottom: 0.5rem;
      font-size: 1.1rem;
      color: #ffffff;
    }

    .copy {
      text-align: center;
      font-size: 0.9rem;
      margin-top: 1rem;
      color: #aacde7;
    }

    #topBtn {
      position: fixed;
      bottom: 30px;
      right: 30px;
      background-color: #0077cc;
      color: white;
      border: none;
      padding: 0.6rem 1rem;
      border-radius: 50px;
      font-size: 1rem;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      display: none;
      z-index: 999;
    }

    #topBtn:hover {
      background-color: #005fa3;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes slideDown {
      from {
        transform: translateY(-100%);
      }

      to {
        transform: translateY(0);
      }
    }

    @media (max-width: 768px) {
      nav {
        flex-direction: column;
        gap: 0.5rem;
      }

      .footer-grid {
        flex-direction: column;
        align-items: center;
      }

      .deal-panel .book-btn {
        position: static;
        display: block;
        margin-top: 1rem;
        width: 100%;
        text-align: center;
      }
    }
  </style>
</head>

<body>
  <header>
    <div class="logo">Aciana Airways</div>
    <nav>
      <a href="index.php">Home</a>
      <a href="destinations.html">Destinations</a>
      <a href="deals.php">Deals</a>
    </nav>
  </header>

  <section class="page">
    <h2>Current Flight Deals</h2>
    <div class="deals">
      <div class="deal-panel">
        <strong>✈️ Manila → Cebu</strong>
        ₱2,999 only this week! Limited seats available — book now and enjoy flexible rebooking.
        <a href="<?php echo isset($_SESSION['user_email']) ? 'book.php' : 'login.php'; ?>"
          style="color:#0077cc; font-weight:bold; text-decoration:underline;">book now</a>
      </div>
      <div class="deal-panel">
        <strong>🏝️ Siargao Summer Sale</strong>
        Get 30% off on roundtrip flights. Promo ends May 15 — fly between May to June.
        <a href="<?php echo isset($_SESSION['user_email']) ? 'book.php' : 'login.php'; ?>"
          style="color:#0077cc; font-weight:bold; text-decoration:underline;">book now</a>
      </div>
      <div class="deal-panel">
        <strong>🌄 Palawan Weekender Promo</strong>
        Free check-in baggage + in-flight refreshments on Friday–Sunday bookings.
        <a href="<?php echo isset($_SESSION['user_email']) ? 'book.php' : 'login.php'; ?>"
          style="color:#0077cc; font-weight:bold; text-decoration:underline;">book now</a>
      </div>
    </div>

    <div class="scroll-extra">
      <h3>ℹ️ More You Should Know</h3>
      <div class="info-box">
        <p><strong>🎫 Flexible Rebooking:</strong> All discounted tickets come with one free date change!</p>
      </div>
      <div class="info-box">
        <p><strong>🐦 Early Bird Rewards:</strong> First 100 bookings get 10% voucher for your next trip.</p>
      </div>
      <div class="info-box">
        <p><strong>🪙 Membership Discount:</strong> Use your Aciana Miles for even bigger savings.</p>
      </div>
    </div>

    <section class="comments-section">
      <h3>💬 Traveler Feedback</h3>
      <div class="comments">
        <div class="comment-panel">
          <p>"The Siargao promo was perfect for my beach trip! Saved so much."</p>
          <div class="user">– Alyssa V.</div>
        </div>
        <div class="comment-panel">
          <p>"We got the Palawan weekend deal — such a smooth trip!"</p>
          <div class="user">– JR & Mon</div>
        </div>
        <div class="comment-panel">
          <p>"Great value for money. Definitely flying with Aciana again!"</p>
          <div class="user">– Miguel T.</div>
        </div>
      </div>
    </section>
  </section>

  <footer>
    <div class="footer-grid">
      <div>
        <h4>About Aciana Airways</h4>
        <p>Aciana Airways is your go-to for safe and affordable domestic air travel across the Philippines.</p>
      </div>
      <div>
        <h4>Contact Us</h4>
        <p>Email: support@acianaair.ph<br>Phone: +63 912 345 6789</p>
      </div>
    </div>
    <div class="copy">&copy; 2025 Aciana Airways – All Rights Reserved.</div>
  </footer>

  <button id="topBtn" onclick="scrollToTop()">↑</button>

  <script>
    const topBtn = document.getElementById('topBtn');
    window.onscroll = function () {
      topBtn.style.display = window.scrollY > 300 ? "block" : "none";
    };
    function scrollToTop() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
  </script>
</body>

</html>