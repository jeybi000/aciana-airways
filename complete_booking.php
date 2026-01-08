<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['user_email'])) {
    echo "<p>You must be logged in to view your bookings.</p>";
    exit;
}

$user_email = $_SESSION['user_email'];

$query = "SELECT * FROM complete_bookings WHERE user_email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $bookings = $result->fetch_all(MYSQLI_ASSOC);
} else {
    echo "<p>No completed bookings found.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Bookings - Aciana Airways</title>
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

        .bookings-table {
            background: white;
            padding: 20px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
            width: 100%;
            border-collapse: collapse;
        }

        .bookings-table th,
        .bookings-table td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }

        .bookings-table th {
            background-color: #0066cc;
            color: white;
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 2rem;
            text-decoration: none;
            color: #0066cc;
            font-weight: bold;
        }

        .back-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <h1>My Bookings</h1>

    <div class="bookings-table">
        <h2>Your Completed Bookings</h2>
        <table>
            <tr>
                <th>Flight #</th>
                <th>Airline</th>
                <th>Origin</th>
                <th>Destination</th>
                <th>Departure</th>
                <th>Arrival</th>
                <th>Booked On</th>
                <th>Ticket</th>
            </tr>
            <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><?= htmlspecialchars($booking['flight_number']) ?></td>
                    <td><?= htmlspecialchars($booking['airline']) ?></td>
                    <td><?= htmlspecialchars($booking['origin']) ?></td>
                    <td><?= htmlspecialchars($booking['destination']) ?></td>
                    <td><?= date("M d, Y - H:i", strtotime($booking['departure_time'])) ?></td>
                    <td><?= date("M d, Y - H:i", strtotime($booking['arrival_time'])) ?></td>
                    <td><?= date("M d, Y", strtotime($booking['booking_date'])) ?></td>
                    <td>
                        <a href="view_ticket.php?booking_id=<?= $booking['id'] ?>" target="_blank" style="text-decoration: none; background-color: #2563eb; color: white; padding: 6px 12px; border-radius: 5px;">View Ticket</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <a href="index.php" class="back-btn">← Back to Flights</a>
</body>

</html>