<?php
session_start();
require_once 'db.php';

// Must be logged in
if (!isset($_SESSION['authenticated']) || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$member_id = $_SESSION['user_id'];

// Fetch all upcoming bookings from today onwards
$stmt = $db->prepare("
    SELECT b.booking_date, f.facility_name, ts.start_time
    FROM bookings b
    JOIN facilities f ON b.facility_id = f.facility_id
    JOIN time_slots ts ON b.slot_id = ts.slot_id
    WHERE b.member_id = ? AND b.booking_date >= CURDATE()
    ORDER BY b.booking_date ASC, ts.start_time ASC
");
$stmt->execute([$member_id]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Group bookings by date
$upcoming = [];
foreach ($bookings as $b) {
    $upcoming[$b['booking_date']][] = [
        'court' => $b['facility_name'],
        'time'  => substr($b['start_time'], 0, 5) // HH:MM
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Upcoming Bookings - Buddies Badminton Club</title>
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: #f1f5f9;
}

.navbar {
    background: #fff;
    max-width: 1400px;
    margin: auto;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
}

.brand {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo {
    width: 45px;
}

.brand h1 {
    font-size: 22px;
    color: #0D47A1;
}

.nav-link {
    display: flex;
    gap: 20px;
    align-items: center;
}

.nav-link a {
    text-decoration: none;
    color: #444;
    font-weight: 500;
}

.nav-link a:hover {
    color: black;
}

.logout-btn {
    background: #1565C0;
    color: white;
    padding: 8px 14px;
    border-radius: 6px;
}

.footer-bottom {
    text-align: center;
    padding: 15px;
    color: #6B7280;
}

.booking {
    max-width: 1200px;
    margin: 40px auto;
    padding: 20px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}

.booking h2 {
    text-align: center;
    margin-bottom: 20px;
}

.booking h3 {
    margin-top: 30px;
    color: #0D47A1;
}

.booking table {
    width: 100%;
    border-collapse: collapse;
}

.booking th,
.booking td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: left;
}

.booking th {
    background: #f1f5ff;
}

/* ===== Responsive ===== */

/* Mobile: max-width 767px */
/* ===== Mobile: max-width 767px ===== */
@media (max-width: 767px) {
    .navbar {
        flex-direction: column;
        align-items: center;
        padding: 10px 15px;
    }

    .nav-link {
        flex-direction: column;
        gap: 8px;
        width: 100%;
        align-items: center;
    }

    .booking {
        margin: 15px 10px;
        padding: 15px;
    }

    .booking h2, .booking h3 {
        text-align: center;
        font-size: 18px;
    }

    .booking table {
        display: block;
        width: 100%;
        overflow-x: auto; 
        border-spacing: 0;
        border-collapse: collapse;
    }

    .booking th,
    .booking td {
        min-width: 120px;  
        text-align: center; 
        padding: 12px 8px;
        font-size: 14px;
        border: 1px solid #ccc;
        white-space: nowrap; 
    }

    .booking th {
        background: #f1f5ff;
        font-weight: 600;
    }

    .footer-bottom {
        font-size: 14px;
    }
}


/* Tablet: 768px - 1024px */
@media (min-width: 768px) and (max-width: 1024px) {
    .navbar {
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: space-between;
        padding: 15px 25px;
    }
    .nav-link {
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 15px;
    }
    .booking {
        margin: 30px 20px;
        padding: 20px;
    }
    .booking table, .booking th, .booking td {
        font-size: 15px;
    }
    .booking table {
        width: 100%;
    }
}


</style>
</head>
<body>

<nav class="navbar">
    <div class="brand">
        <img src="img/courtlogo.jpg" class="logo" alt="Logo">
        <h1>Buddies Badminton Club</h1>
    </div>
    <div class="nav-link">
        <a href="index.php">Home</a>
        <a href="book.php">Book</a>
        <a href="upcome.php">Upcome</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</nav>

<section class="booking">
    <h2>📋 Upcoming Bookings</h2>

    <?php if (!empty($upcoming)): ?>
        <?php foreach ($upcoming as $date => $slots): ?>
            <h3><?= date('d M Y', strtotime($date)) ?></h3>
            <table>
                <tr>
                    <th>Court</th>
                    <th>Time</th>
                </tr>
                <?php foreach ($slots as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['court']) ?></td>
                    <td><?= htmlspecialchars($s['time']) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <br>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No upcoming bookings.</p>
    <?php endif; ?>

</section>

<footer class="footer-bottom">
    <p>&copy; 2026 Buddies Badminton Club. All rights reserved.</p>
</footer>

</body>
</html>
