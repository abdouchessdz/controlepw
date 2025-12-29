<?php
include 'config.php';
$event = $_POST['event'];
$tickets = $_POST['tickets'];
$conn->query("INSERT INTO bookings(event,tickets) VALUES('$event','$tickets')");
echo "<p style='color:green'>تم الحجز بنجاح ✅</p>";
?>
