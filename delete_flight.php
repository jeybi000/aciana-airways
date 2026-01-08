<?php
session_start();
include 'connection.php';


if (isset($_GET['id'])) {
    $flight_id = intval($_GET['id']); 

    $stmt = $conn->prepare("DELETE FROM flights WHERE id = ?");

    if ($stmt) {
        $stmt->bind_param("i", $flight_id);

        if ($stmt->execute()) {
            echo "<script>alert('Flight deleted successfully!'); window.location.href = 'view_flight.php';</script>";
        } else {
            echo "<script>alert('Error deleting flight. Please try again.'); window.history.back();</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Failed to prepare the SQL statement.'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Invalid flight ID.'); window.history.back();</script>";
}

$conn->close();
?>