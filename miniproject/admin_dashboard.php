<?php
session_start();
require_once 'db.php';


if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'], $_POST['booking_id'])) {
        $action = $_POST['action'];
        $booking_id = intval($_POST['booking_id']);

        if ($action === 'cancel') {
            $stmt = $db->prepare("UPDATE bookings SET status='cancelled' WHERE booking_id=:id");
            $stmt->execute(['id' => $booking_id]);
        } elseif ($action === 'approve') {
            $stmt = $db->prepare("UPDATE bookings SET status='approved' WHERE booking_id=:id");
            $stmt->execute(['id' => $booking_id]);
        }
    }
}



$total_members = $db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();


$total_facilities = $db->query("SELECT COUNT(*) FROM facilities")->fetchColumn();


$stmt = $db->prepare("SELECT COUNT(*) FROM bookings WHERE booking_date = CURDATE()");
$stmt->execute();
$today_bookings = $stmt->fetchColumn();


$stmt = $db->query("
    SELECT 
        b.booking_id,
        u.name AS member_name,
        u.email,
        f.facility_name,
        ts.start_time,
        ts.end_time,
        b.booking_date,
        b.status
    FROM bookings b
    JOIN users u ON b.member_id = u.user_id
    JOIN facilities f ON b.facility_id = f.facility_id
    JOIN time_slots ts ON b.slot_id = ts.slot_id
    ORDER BY b.booking_date DESC, ts.start_time ASC
");
$all_bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<style>

body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background: #f5f5f5;
}

h1, h2 {
    color: #1565C0;
    margin: 0 0 10px;
}

.links {
    margin-bottom: 20px;
}

a.logout {
    display: inline-block;
    padding: 8px 16px;
    background-color: #D32F2F;
    color: white;
    text-decoration: none;
    font-weight: bold;
    border-radius: 5px;
    transition: 0.2s;
}

a.logout:hover {
    background-color: #B71C1C;
}


.stats {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
    flex-wrap: wrap;
    justify-content: center;
}

.card {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    flex: 1 1 150px;
    text-align: center;
    min-width: 120px;
}

.stats .card p {
    font-size: 24px;
    font-weight: bold;
    margin: 5px 0 0;
}


table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    margin-bottom: 20px;
}

th, td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center;
}

th {
    background: #e3f2fd;
}


button {
    padding: 5px 8px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    margin: 2px;
}

.approve {
    background: #2E7D32;
    color: white;
}

.cancel {
    background: #D32F2F;
    color: white;
}


@media (max-width: 900px) {
    .stats {
        flex-direction: row;
        gap: 15px;
        justify-content: center;
    }
    .card {
        flex: 1 1 100px;
        max-width: 200px;
    }
}

@media (max-width: 600px) {
    body {
        margin: 10px;
    }

    .stats {
        flex-direction: column;
        gap: 20px;
        align-items: center;
        width: 100%;
        margin-bottom: 25px;
    }

    .card {
        width: 90%;
        padding: 25px 20px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        text-align: center;
        transition: transform 0.2s;
    }

    .card:hover {
        transform: translateY(-3px);
    }

    h1 {
        font-size: 22px;
        text-align: center;
        margin-bottom: 15px;
    }

    h2 {
        font-size: 18px;
        margin-bottom: 10px;
    }

    a.logout {
        display: block;
        width: 50%;
        max-width: 200px;
        margin: 0 auto 20px;
        padding: 12px 0;
        text-align: center;
        font-size: 16px;
    }

    table {
        display: block;
        overflow-x: auto;
        width: 100%;
        white-space: nowrap;
    }

    th, td {
        padding: 10px 5px;
        font-size: 14px;
    }

    button {
        padding: 8px 12px;
        font-size: 14px;
        border-radius: 6px;
    }
}
</style>
</head>
<body>

<h1>Admin Dashboard</h1>

<div class="links">
    <a href="logout.php" class="logout">Logout</a>
</div>

<div class="stats">
    <div class="card"><h2>Total Users</h2><p><?= $total_members ?></p></div>
    <div class="card"><h2>Total Facilities</h2><p><?= $total_facilities ?></p></div>
    <div class="card"><h2>Today's Bookings</h2><p><?= $today_bookings ?></p></div>
</div>

<h2>All Bookings</h2>
<table>
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Email</th>
    <th>Facility</th>
    <th>Time Slot</th>
    <th>Date</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php foreach($all_bookings as $b): ?>
<tr>
    <td><?= $b['booking_id'] ?></td>
    <td><?= htmlspecialchars($b['member_name']) ?></td>
    <td><?= htmlspecialchars($b['email']) ?></td>
    <td><?= htmlspecialchars($b['facility_name']) ?></td>
    <td><?= $b['start_time'] ?> - <?= $b['end_time'] ?></td>
    <td><?= $b['booking_date'] ?></td>
    <td><?= ucfirst($b['status']) ?></td>
    <td>
        <?php if($b['status'] === 'pending'): ?>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="booking_id" value="<?= $b['booking_id'] ?>">
                <input type="hidden" name="action" value="approve">
                <button class="approve">Approve</button>
            </form>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="booking_id" value="<?= $b['booking_id'] ?>">
                <input type="hidden" name="action" value="cancel">
                <button class="cancel">Cancel</button>
            </form>
        <?php else: ?>
            <?= ucfirst($b['status']) ?>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>

</table>
</body>
</html>
