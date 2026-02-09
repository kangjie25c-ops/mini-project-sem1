<?php
// index.php - Protected home page
session_start();

// Check if user is logged in
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    header('Location: login.php');
    exit;
}

$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home - Buddies Badminton Club</title>
<style>
/* ===== Base ===== */
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background: #f1f5f9;
}

/* ===== Navbar ===== */
.navbar{
    background:#fff;
    max-width:1400px;
    margin:auto;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
    flex-wrap: wrap;
}

.brand{
    display:flex;
    align-items:center;
    gap:10px;
}

.logo{
    width:50px;
}

.brand h1{
    font-size:22px;
    color:#0D47A1;
}

.nav-link{
    display:flex;
    gap:15px;
    align-items:center;
    flex-wrap: wrap;
}

.nav-link a{
    text-decoration:none;
    color:#444;
    font-weight:500;
    padding:6px 12px;
    border-radius:6px;
    transition: background 0.2s;
}

.nav-link a:hover{
    background: #e3f2fd;
    color:#0D47A1;
}

.logout-btn{
    background:#1565C0;
    color:white;
    padding:8px 14px;
    border-radius:6px;
}

/* ===== Main Content ===== */
.main-content{
    flex:1;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding:20px;
    max-width:1200px;
    margin:auto;
}

.main-content h2{
    font-size:36px;
    color:#0D47A1;
    margin-bottom:20px;
}

.main-content img{
    width:60%;
    max-width:600px;
    border-radius:12px;
    margin-bottom:25px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
}

.main-buttons a{
    display:inline-block;
    padding:15px 30px;
    margin:10px;
    background:#1565C0;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-size:18px;
    font-weight:600;
    transition:0.2s,  0.2s;
}

.main-buttons a:hover{
    background:#0D47A1;
    transform: translateY(-2px);
}

/* ===== Footer ===== */
.footer-bottom{
    text-align:center;
    padding:10px;
    color:#6B7280;
    font-size:14px;
}

/* ================== Tablet ================== */
@media (max-width: 900px){
    .main-content img{
        width:80%;
    }

    .main-buttons a{
        padding:12px 22px;
        font-size:16px;
        margin:6px;
    }

    .navbar{
        padding:15px 20px;
    }

    .brand h1{
        font-size:20px;
    }

    .nav-link a{
        padding:6px 10px;
        font-size:14px;
    }
}

/* ================== Mobile ================== */
@media (max-width: 600px){
    .navbar{
        flex-direction: column;
        align-items: flex-start;
        padding:15px;
    }

    .nav-link{
        flex-direction: column;
        gap:8px;
        width:100%;
        margin-top:10px;
    }

    .nav-link a{
        width:100%;
        text-align:center;
        padding:10px 0;
        font-size:16px;
    }

    .main-content h2{
        font-size:24px;
        margin-bottom:15px;
    }

    .main-content img{
        width:90%;
        margin-bottom:20px;
    }

    .main-buttons{
        display:flex;
        flex-direction:column;
        gap:10px;
        width:100%;
        align-items:center;
    }

    .main-buttons a{
        width:80%;
        padding:12px 0;
        font-size:16px;
    }

    .footer-bottom{
        font-size:12px;
        padding:8px 0;
    }
}
</style>
</head>
<body>

<nav class="navbar">
<div class="brand">
<img src="img/courtlogo.jpg" class="logo">
<h1>Buddies Badminton Club</h1>
</div>

<div class="nav-link">
<a href="index.php">Home</a>
<a href="book.php">Book</a>
<a href="upcome.php">Upcome</a>
<a href="logout.php" class="logout-btn">Logout</a>
</div>
</nav>

<div class="main-content">
<h2>Welcome, <?= htmlspecialchars($email) ?>!</h2>
<img src="img/court map.webp" alt="Badminton Court">
<div class="main-buttons">
    <a href="book.php">🏸 Book Court</a>
    <a href="upcome.php">📋 View My Bookings</a>
</div>
</div>

<footer class="footer-bottom">
<p>&copy; 2026 Buddies Badminton Club. All rights reserved.</p>
</footer>

</body>
</html>
