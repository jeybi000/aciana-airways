<?php
session_start();
include 'connection.php';

$query = "SELECT * FROM flights ORDER BY booking_date DESC";
$result = $conn->query($query);

$flights = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $flights[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Flights - Aciana Airways (Admin View)</title>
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
            background: white;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #0066cc;
            color: white;
        }

        .no-flights {
            text-align: center;
            margin-top: 2rem;
            color: #666;
        }

        a.back {
            display: block;
            text-align: center;
            margin-top: 2rem;
            text-decoration: none;
            color: #0066cc;
            font-weight: bold;
        }

        a.back:hover {
            text-decoration: underline;
        }

        .action-btns a {
            padding: 6px 12px;
            margin: 0 4px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
        }

        .update-btn {
            background-color: #4CAF50;
            color: white;
        }

        .update-btn:hover {
            background-color: #45a049;
        }

        .delete-btn {
            background-color: #f44336;
            color: white;
        }

        .delete-btn:hover {
            background-color: #e53935;
        }
    </style>
</head>

<body>
    <h1>All Flights Created by Admin</h1>

    <?php if (count($flights) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Flight #</th>
                    <th>Airline</th>
                    <th>Origin</th>
                    <th>Destination</th>
                    <th>Departure</th>
                    <th>Arrival</th>
                    <th>Booked On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($flights as $flight): ?>
                    <tr>
                        <td><?= htmlspecialchars($flight['flight_number']) ?></td>
                        <td><?= htmlspecialchars($flight['airline']) ?></td>
                        <td><?= htmlspecialchars($flight['origin']) ?></td>
                        <td><?= htmlspecialchars($flight['destination']) ?></td>
                        <td><?= date("M d, Y - H:i", strtotime($flight['departure_time'])) ?></td>
                        <td><?= date("M d, Y - H:i", strtotime($flight['arrival_time'])) ?></td>
                        <td><?= date("M d, Y", strtotime($flight['booking_date'])) ?></td>
                        <td class="action-btns">
                            <a href="update_flight.php?id=<?= $flight['id'] ?>" class="update-btn">Update</a>
                            <a href="delete_flight.php?id=<?= $flight['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this flight?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="no-flights">No flights found.</div>
    <?php endif; ?>

    <a href="admin.php" class="back">← Back to Admin Dashboard</a>
</body>

</html>