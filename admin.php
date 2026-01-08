<?php
session_start();
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $flight_number = $_POST['flight_number'];
  $airline = $_POST['airline'];
  $origin = $_POST['origin'];
  $destination = $_POST['destination'];
  $departure_time = $_POST['departure_time'];
  $arrival_time = $_POST['arrival_time'];

  $stmt = $conn->prepare("INSERT INTO flights 
    (flight_number, airline, origin, destination, departure_time, arrival_time, booking_date, user_email) 
    VALUES (?, ?, ?, ?, ?, ?, NOW(), NULL)");

  if ($stmt) {
    $stmt->bind_param("ssssss", $flight_number, $airline, $origin, $destination, $departure_time, $arrival_time);

    if ($stmt->execute()) {
      echo "<script>alert('Flight added successfully!'); window.location.href='view_flight.php';</script>";
    } else {
      echo "<script>alert('Error: " . $stmt->error . "'); window.history.back();</script>";
    }

    $stmt->close();
  } else {
    echo "<script>alert('Database error while preparing statement.'); window.history.back();</script>";
  }

  $conn->close();
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard – Aciana Airways</title>
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  <style>
    :root {
      --primary: #2563eb;
      --accent: #2563eb;
      --gray: #6b7280;
      --light: #f9fafb;
      --white: #ffffff;
      --border: #e5e7eb;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      margin: 0;
      background-color: var(--light);
      color: #111827;
    }

    header {
      background-color: var(--primary);
      color: white;
      padding: 1.5rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    header h1 {
      font-size: 1.8rem;
    }

    .logout-btn {
      background-color: white;
      color: var(--primary);
      padding: 0.5rem 1rem;
      border-radius: 8px;
      border: none;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .logout-btn:hover {
      background-color: var(--border);
    }

    .container {
      max-width: 1200px;
      margin: 2rem auto;
      padding: 0 2rem;
    }

    h2 {
      margin-top: 2rem;
      margin-bottom: 1rem;
      color: var(--primary);
    }

    .card {
      background: white;
      padding: 1.5rem;
      border-radius: 16px;
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.05);
      margin-bottom: 2rem;
    }

    .flight-entry {
      display: grid;
      grid-template-columns: 2fr 2fr 1fr 1fr;
      padding: 0.8rem 0;
      border-bottom: 1px solid var(--border);
    }

    .flight-entry input {
      width: 95%;
      padding: 0.5rem;
      border-radius: 6px;
      border: 1px solid var(--border);
    }

    .flight-entry:last-child {
      border-bottom: none;
    }

    .update-btn {
      padding: 0.6rem 1rem;
      background-color: var(--accent);
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 10px;
    }

    .view-btn {
      padding: 0.6rem 1rem;
      background-color: #34d399;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 10px;
      margin-left: 10px;
    }

    footer {
      background-color: #1f2937;
      color: #d1d5db;
      text-align: center;
      padding: 2rem;
      margin-top: 3rem;
    }

    @media (max-width: 768px) {
      .flight-entry {
        grid-template-columns: 1fr;
        gap: 0.5rem;
      }
    }
  </style>
</head>

<body>

  <header>
    <h1>Admin Dashboard</h1>
    <button class="logout-btn" onclick="logout()">Logout</button>
  </header>

  <div class="container">
    <h2 data-aos="fade-right">Add New Flight</h2>
    <div class="card" data-aos="fade-up">
      <form action="admin.php" method="POST">
        <div class="flight-entry">
          <input type="text" name="flight_number" placeholder="Flight #" required>
          <input type="text" name="airline" placeholder="Airline" required>
          <input type="text" name="origin" placeholder="Origin" required>
          <input type="text" name="destination" placeholder="Destination" required>
        </div>
        <div class="flight-entry">
          <input type="datetime-local" name="departure_time" required>
          <input type="datetime-local" name="arrival_time" required>
        </div>
        <div class="flight-entry" style="justify-content: space-between; display: flex;">
          <button type="submit" class="update-btn">Create Flight</button>
          <a href="view_flight.php" class="view-btn-link"><button type="button" class="view-btn">View Flights</button></a>
        </div>
      </form>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Aciana Airways – Admin Portal</p>
    <p>Need help? Email: admin@acianaair.com</p>
  </footer>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init();

    function logout() {
      if (confirm("Are you sure you want to logout?")) {
        window.location.href = "login.php";
      }
    }
  </script>

</body>

</html>