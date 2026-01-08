<?php
session_start();  

include 'connection.php';  

if (!isset($_SESSION['booking_id'])) {
    echo "No valid session. Please book a flight first.";
    exit;
}

$booking_id = $_SESSION['booking_id'];  

$stmt = $conn->prepare("SELECT * FROM ticket WHERE booking_id = ?");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$ticket = $stmt->get_result()->fetch_assoc();

if (!$ticket) {
    echo "No ticket found for this booking.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aciana Airways – E-Ticket</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 2rem;
            background: #f0f4f8;
        }

        .ticket {
            background: white;
            padding: 2rem;
            max-width: 600px;
            margin: auto;
            border: 1px solid #ccc;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .ticket h2 {
            text-align: center;
            color: #2563eb;
        }

        .ticket table {
            width: 100%;
            margin-top: 1rem;
        }

        .ticket th,
        .ticket td {
            text-align: left;
            padding: 8px;
        }

        .ticket th {
            width: 35%;
            background: #f2f2f2;
        }

        .print-btn {
            display: block;
            width: 100%;
            margin-top: 2rem;
            text-align: center;
        }

        .print-btn button {
            padding: 10px 20px;
            font-size: 16px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .print-btn button:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>

    <div class="ticket">
        <h2>Aciana Airways E-Ticket</h2>
        <table>
            <tr>
                <th>Name:</th>
                <td><?= htmlspecialchars($ticket['first_name']) . ' ' . htmlspecialchars($ticket['middle_name']) . ' ' . htmlspecialchars($ticket['last_name']) ?>
                </td>
            </tr>
            <tr>
                <th>Birthday:</th>
                <td><?= htmlspecialchars($ticket['birthday']) ?></td>
            </tr>
            <tr>
                <th>Age:</th>
                <td><?= htmlspecialchars($ticket['age']) ?></td>
            </tr>
            <tr>
                <th>Gender:</th>
                <td><?= htmlspecialchars($ticket['gender']) ?></td>
            </tr>
            <tr>
                <th>Address:</th>
                <td><?= htmlspecialchars($ticket['address']) ?></td>
            </tr>
            <tr>
                <th>Flight Date:</th>
                <td><?= htmlspecialchars($ticket['flight_date']) ?></td>
            </tr>
            <tr>
                <th>Payment Method:</th>
                <td><?= htmlspecialchars($ticket['payment_method']) ?></td>
            </tr>
            <tr>
                <th>Account Name:</th>
                <td><?= htmlspecialchars($ticket['account_name']) ?></td>
            </tr>
            <tr>
                <th>Issued On:</th>
                <td><?= date("F j, Y", strtotime($ticket['created_at'])) ?></td>
            </tr>
        </table>

        <div class="print-btn">
            <button onclick="window.print()">🖨️ Print Ticket</button>
        </div>
    </div>

</body>

</html>

<?php
$conn->close(); 
?>