<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['authenticated'])) {
    http_response_code(401);
    echo json_encode([]);
    exit;
}

$date = $_GET['date'] ?? null;
if (!$date) {
    echo json_encode([]);
    exit;
}


$stmt = $db->prepare("
    SELECT f.facility_name, ts.start_time
    FROM bookings b
    JOIN facilities f ON b.facility_id = f.facility_id
    JOIN time_slots ts ON b.slot_id = ts.slot_id
    WHERE booking_date = ?
");
$stmt->execute([$date]);
$booked = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($booked);
