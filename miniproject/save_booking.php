<?php
session_start();
require_once 'db.php';

// Must be logged in
if (!isset($_SESSION['authenticated']) || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Only handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $member_id = $_SESSION['user_id'];
    $date   = $_POST['date'] ?? null;
    $times  = array_filter(array_map('trim', explode(",", $_POST['times'] ?? '')));
    $courts = array_filter(array_map('trim', explode(",", $_POST['courts'] ?? '')));
    $total  = $_POST['total'] ?? 0;

    if (!$date || empty($times) || empty($courts)) {
        die("Missing booking info");
    }

    try {
        $db->beginTransaction();

        foreach ($courts as $courtName) {

            // Get facility ID
            $stmt = $db->prepare("SELECT facility_id FROM facilities WHERE facility_name = ?");
            $stmt->execute([$courtName]);
            $facility = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$facility) continue;

            foreach ($times as $time) {

                // Get slot ID
                $stmt = $db->prepare("SELECT slot_id FROM time_slots WHERE start_time = ?");
                $stmt->execute([$time . ":00"]);
                $slot = $stmt->fetch(PDO::FETCH_ASSOC);
                if (!$slot) continue;

                // Insert booking
                $insert = $db->prepare("
                    INSERT INTO bookings
                    (facility_id, member_id, slot_id, booking_date, status)
                    VALUES (?, ?, ?, ?, 'pending')
                    ON DUPLICATE KEY UPDATE status='pending'
                ");

                $insert->execute([
                    $facility['facility_id'],
                    $member_id,
                    $slot['slot_id'],
                    $date
                ]);
            }
        }

        $db->commit();

        // Redirect to upcoming bookings page
        header("Location: upcome.php");
        exit;

    } catch (PDOException $e) {
        $db->rollBack();
        die("Error saving booking: " . $e->getMessage());
    }
}
