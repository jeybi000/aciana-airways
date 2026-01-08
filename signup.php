<?php
include("connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $full_name = isset($_POST['full_name']) ? $_POST['full_name'] : '';
  $email = isset($_POST['email']) ? $_POST['email'] : '';
  $password = isset($_POST['password']) ? $_POST['password'] : '';
  $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
  $role = isset($_POST['role']) ? $_POST['role'] : 'user'; 

  if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
    echo "<script>alert('All fields are required!'); window.location.href='signup.php'</script>";
    exit;
  }

  if ($password !== $confirm_password) {
    echo "<script>alert('Passwords do not match!'); window.location.href='signup.php'</script>";
    exit;
  }

  $full_name = mysqli_real_escape_string($conn, $full_name);
  $email = mysqli_real_escape_string($conn, $email);
  $password = mysqli_real_escape_string($conn, $password);

  $sql_check_email = "SELECT * FROM accounts WHERE email = ?";
  $stmt = $conn->prepare($sql_check_email);
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows > 0) {
    echo "<script>alert('The email address is already registered. Please use a different email.'); window.location.href='signup.php'</script>";
    exit;
  }

  $hashed_password = password_hash($password, PASSWORD_DEFAULT);

  $sql = "INSERT INTO accounts (full_name, email, password, role) VALUES (?, ?, ?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ssss", $full_name, $email, $hashed_password, $role);

  if ($stmt->execute()) {
    echo "<script>alert('Account Successfully Created! Redirecting to Login'); window.location.href='login.php'</script>";
  } else {
    echo "Error: " . $stmt->error;
  }

  $stmt->close();
  $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign Up | Aciana Airways</title>
  <style>
    body {
      background-color: #f0f8ff;
      color: #0a2342;
      font-family: -apple-system, BlinkMacSystemFont, "San Francisco", "Helvetica Neue", sans-serif;
      margin: 0;
      padding: 0;
    }

    header {
      background-color: #0077cc;
      color: white;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-size: 1.8rem;
      font-weight: bold;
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

    main {
      padding: 3rem 2rem;
      max-width: 400px;
      margin: auto;
    }

    h2 {
      font-size: 2rem;
      text-align: center;
      color: #005fa3;
      margin-bottom: 2rem;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 1rem;
      background-color: #ffffff;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 119, 204, 0.15);
    }

    label {
      font-size: 1rem;
      color: #0077cc;
      margin-bottom: 0.5rem;
    }

    input,
    select {
      padding: 0.75rem;
      border: 1px solid #cce7ff;
      border-radius: 8px;
      font-size: 1rem;
    }

    input:focus,
    select:focus {
      outline: none;
      border-color: #0077cc;
      box-shadow: 0 0 0 2px rgba(0, 119, 204, 0.2);
    }

    button {
      background-color: #0077cc;
      color: white;
      border: none;
      padding: 0.75rem;
      font-size: 1rem;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #005fa3;
    }

    p {
      text-align: center;
      margin-top: 1rem;
    }

    p a {
      color: #0077cc;
      text-decoration: none;
      font-weight: 500;
    }

    p a:hover {
      text-decoration: underline;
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

    @media (max-width: 768px) {
      nav {
        flex-direction: column;
        gap: 0.5rem;
      }

      .footer-grid {
        flex-direction: column;
        align-items: center;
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
      <a href="login.php">Login</a>
    </nav>
  </header>

  <main>
    <h2>Create an Account</h2>
    <form action="signup.php" method="POST">
      <input type="text" name="full_name" placeholder="Full Name" required />
      <input type="email" name="email" placeholder="Email Address" required />
      <input type="password" name="password" placeholder="Create Password" required />
      <input type="password" name="confirm_password" placeholder="Confirm Password" required />

      <select name="role" required>
        <option value="user">User</option>
        <option value="admin">Admin</option>
      </select>

      <button type="submit">Sign Up</button>
    </form>

    <p>Already have an account? <a href="login.php">Login Here</a></p>
  </main>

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
</body>

</html>