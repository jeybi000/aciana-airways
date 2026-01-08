<?php
session_start();
include 'connection.php';

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $lastName = trim($_POST['lastName']);
  $firstName = trim($_POST['firstName']);
  $middleName = trim($_POST['middleName']);
  $address = trim($_POST['address']);
  $birthday = $_POST['birthday'];
  $age = (int) $_POST['age'];
  $gender = $_POST['gender'];
  $flightDate = $_POST['flightDate'];
  $payment = $_POST['payment'];
  $accountName = isset($_POST['accountName']) ? trim($_POST['accountName']) : '';

  if (
    empty($lastName) || empty($firstName) || empty($address) || empty($birthday) ||
    empty($age) || empty($gender) || empty($flightDate) || empty($payment) || empty($accountName)
  ) {
    $error = "All fields are required.";
  } else {
    $stmt = $conn->prepare("INSERT INTO ticket 
      (last_name, first_name, middle_name, address, birthday, age, gender, flight_date, payment_method, account_name)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if ($stmt) {
      $stmt->bind_param(
        "ssssssssss",
        $lastName,
        $firstName,
        $middleName,
        $address,
        $birthday,
        $age,
        $gender,
        $flightDate,
        $payment,
        $accountName
      );

      if ($stmt->execute()) {
        $booking_id = $stmt->insert_id;
        $_SESSION['booking_id'] = $booking_id;

        header("Location: routes.php");
        exit();
      } else {
        $error = "❌ Error: " . $stmt->error;
      }

      $stmt->close();
    } else {
      $error = "❌ Prepare failed: " . $conn->error;
    }
  }

  $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Aciana Airways – Book a Flight</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-blue: #2563eb;
      --hover-blue: #1d4ed8;
      --accent-purple: #2563eb;
      --light-bg: #f9fafb;
      --gray-text: #6b7280;
      --card-bg: #ffffff;
      --border: #e5e7eb;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--light-bg);
      margin: 0;
      padding: 0;
      color: #1f2937;
    }

    header {
      background-color: var(--primary-blue);
      color: white;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    nav a {
      color: white;
      margin-left: 1rem;
      text-decoration: none;
      font-weight: 500;
    }

    .container {
      max-width: 1000px;
      margin: 2rem auto;
      padding: 2rem;
    }

    h2 {
      text-align: center;
      color: var(--primary-blue);
      margin-bottom: 2rem;
    }

    .form-card {
      background: var(--card-bg);
      padding: 2rem;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.5rem;
    }

    .form-card label {
      display: block;
      font-weight: 600;
      margin-bottom: 0.3rem;
    }

    .form-card input,
    .form-card select {
      width: 100%;
      padding: 0.75rem;
      margin-bottom: 1rem;
      border: 1px solid var(--border);
      border-radius: 10px;
      font-size: 0.95rem;
    }

    .full-width {
      grid-column: span 2;
    }

    .btn {
      background-color: var(--primary-blue);
      color: white;
      font-weight: bold;
      padding: 1rem;
      border: none;
      cursor: pointer;
      border-radius: 12px;
      font-size: 1rem;
      width: 100%;
      transition: background 0.3s ease;
    }

    .btn:hover {
      background-color: var(--hover-blue);
    }

    .payment-methods {
      display: flex;
      justify-content: space-between;
      gap: 1rem;
    }

    .payment-methods label {
      flex: 1;
      text-align: center;
      font-size: 0.85rem;
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 0.5rem;
      background: #fff;
      cursor: pointer;
    }

    .payment-methods input {
      margin-bottom: 0.5rem;
    }

    .payment-methods img {
      width: 60px;
      height: auto;
      margin-top: 0.3rem;
    }

    .account-name {
      margin-top: -1rem;
      display: none;
    }

    .account-name input {
      padding: 0.6rem;
      border-radius: 8px;
      width: 100%;
      border: 1px solid var(--border);
    }

    footer {
      background: #1f2937;
      padding: 2rem;
      text-align: center;
      color: #d1d5db;
      margin-top: 3rem;
    }

    footer p {
      margin: 0.3rem 0;
    }

    @media (max-width: 768px) {
      .form-card {
        grid-template-columns: 1fr;
      }

      .full-width {
        grid-column: span 1;
      }
    }
  </style>
</head>

<body>

  <header>
    <h1>Aciana Airways</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="deals.php">Deals</a>
      <a href="support.html">Support</a>
      <a href="complete_booking.php">My Flights</a>
    </nav>
  </header>

  <div class="container">
    <h2>Fill up for E-Ticket</h2>

    <?php if (!empty($error))
      echo "<p style='color:red; text-align:center;'>$error</p>"; ?>
    <?php if (!empty($success))
      echo "<p style='color:green; text-align:center;'>$success</p>"; ?>

    <form id="bookingForm" class="form-card" method="POST" action="">
      <div>
        <label for="lastName">Last Name:</label>
        <input type="text" id="lastName" name="lastName" required>

        <label for="firstName">First Name:</label>
        <input type="text" id="firstName" name="firstName" required>

        <label for="middleName">Middle Name:</label>
        <input type="text" id="middleName" name="middleName">

        <label for="address">Address:</label>
        <input type="text" id="address" name="address" required>
      </div>

      <div>
        <label for="birthday">Birthday:</label>
        <input type="date" id="birthday" name="birthday" required>

        <label for="age">Age:</label>
        <input type="number" id="age" name="age" required>

        <label for="gender">Gender:</label>
        <select id="gender" name="gender" required>
          <option value="">--Select--</option>
          <option>Male</option>
          <option>Female</option>
          <option>Other</option>
        </select>

        <label for="flightDate">Flight Date:</label>
        <input type="date" id="flightDate" name="flightDate" required>
      </div>

      <div class="full-width">
        <label>Choose Payment Method:</label>
        <div class="payment-methods">
          <label><input type="radio" name="payment" value="Visa" required><br>
            <img src="https://logolook.net/wp-content/uploads/2021/06/Paypal-Logo-2007.png" alt="Visa">
          </label>
          <label><input type="radio" name="payment" value="GCash"><br>
            <img src="https://1000logos.net/wp-content/uploads/2023/05/GCash-Logo.png" alt="GCash">
          </label>
          <label><input type="radio" name="payment" value="Bank"><br>
            <img src="https://nuhartclinic.com.ph/wp-content/uploads/2021/04/1280px-BDO_Unibank_logo.svg-1.png"
              alt="Bank">
          </label>
        </div>
      </div>

      <div class="full-width account-name" id="accountNameField">
        <label for="accountName" id="accountLabel">Account Name:</label>
        <input type="text" id="accountName" name="accountName" placeholder="Enter account holder's name">
      </div>

      <div class="full-width">
        <button type="submit" class="btn">Continue for Booking</button>
      </div>
    </form>
  </div>

  <footer>
    <p>&copy; 2025 Aciana Airways</p>
    <p>Find us on social media | support@acianaair.com</p>
  </footer>

  <script>
    document.querySelectorAll('input[name="payment"]').forEach(radio => {
      radio.addEventListener('change', () => {
        const field = document.getElementById('accountNameField');
        const label = document.getElementById('accountLabel');
        const value = radio.value;
        field.style.display = 'block';
        label.textContent = `${value} Account Name:`;
      });
    });
  </script>
</body>

</html>