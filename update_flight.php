<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}
else {
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('Invalid flight ID.'); window.location.href = 'view_flight.php';</script>";
    exit;
}

$flight_id = intval($_GET['id']);

$flight = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $flight_number = $_POST['flight_number'];
    $airline = $_POST['airline'];
    $origin = $_POST['origin'];
    $destination = $_POST['destination'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];

    $update_stmt = $conn->prepare("UPDATE flights SET flight_number = ?, airline = ?, origin = ?, destination = ?, departure_time = ?, arrival_time = ? WHERE id = ?");
    if ($update_stmt) {
        $update_stmt->bind_param("ssssssi", $flight_number, $airline, $origin, $destination, $departure_time, $arrival_time, $flight_id);
        if ($update_stmt->execute()) {
            echo "<script>alert('Flight updated successfully!'); window.location.href = 'view_flight.php';</script>";
            exit;
        } else {
            echo "<script>alert('Update error: " . $update_stmt->error . "'); window.history.back();</script>";
            exit;
        }
        $update_stmt->close();
    } else {
        echo "<script>alert('Error preparing update statement.'); window.history.back();</script>";
        exit;
    }
}

$stmt = $conn->prepare("SELECT * FROM flights WHERE id = ?");
if ($stmt) {
    $stmt->bind_param("i", $flight_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $flight = $result->fetch_assoc();
    $stmt->close();

    if (!$flight) {
        echo "<script>alert('Flight not found.'); window.location.href = 'create_flight.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Error fetching flight details.'); window.history.back();</script>";
    exit;
}

$conn->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Update Flight</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f7ff;
            padding: 2rem;
        }

        h1 {
            text-align: center;
            color: #003366;
        }

        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #0066cc;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #005bb5;
        }

        .back-btn {
            text-align: center;
            margin-top: 1rem;
        }

        .back-btn a {
            text-decoration: none;
            color: #0066cc;
        }
    </style>
</head>

<body>
    <h1>Update Flight Details</h1>

    <div class="form-container">
        <form action="update_flight.php?id=<?= htmlspecialchars($flight_id) ?>" method="POST">
            <input type="text" name="flight_number" value="<?= htmlspecialchars($flight['flight_number']) ?>" required
                placeholder="Flight #">
            <input type="text" name="airline" value="<?= htmlspecialchars($flight['airline']) ?>" required
                placeholder="Airline">
            <input type="text" name="origin" value="<?= htmlspecialchars($flight['origin']) ?>" required
                placeholder="Origin">
            <input type="text" name="destination" value="<?= htmlspecialchars($flight['destination']) ?>" required
                placeholder="Destination">
            <input type="datetime-local" name="departure_time"
                value="<?= date('Y-m-d\TH:i', strtotime($flight['departure_time'])) ?>" required>
            <input type="datetime-local" name="arrival_time"
                value="<?= date('Y-m-d\TH:i', strtotime($flight['arrival_time'])) ?>" required>
            <button type="submit">Update Flight</button>
        </form>
        <div class="back-btn">
            <a href="view_flight.php">← Back to Flights</a>
        </div>
    </div>
</body>

</html>