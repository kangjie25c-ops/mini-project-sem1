<?php
session_start();
if (isset($_SESSION['user_id'])) {
    echo "Current user ID: " . $_SESSION['user_id'];
} else {
    echo "No user logged in.";
}
require_once 'db.php';

if (!isset($_SESSION['authenticated']) || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION['email'];
$member_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buddies Badminton Club</title>

<style>
/* ===== Global ===== */
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f1f5f9;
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

.bookcourt {
    max-width: 1200px;
    margin: 40px auto;
}

.bookcourt h2 {
    text-align: center;
}

.bookcourt img {
    padding-left: 100px;
    width: 80%;
    border-radius: 12px;
    margin-bottom: 25px;
}

.container {
    display: flex;
    gap: 30px;
    align-items: flex-start;
}

.form,
.cart {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}

.form {
    flex: 2;
}

.cart {
    flex: 1;
    height: 100%;
}

.step {
    margin-bottom: 20px;
}

select,
input {
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

.court-box {
    border: 1px solid #e2e8f0;
    padding: 12px;
    margin-bottom: 10px;
    border-radius: 8px;
    transition: 0.2s;
}

.court-box:hover {
    background: #f1f5ff;
    border-color: #1565C0;
}

.btn {
    display: inline-block;
    padding: 10px 16px;
    background: #1565C0;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    margin-top: 15px;
    font-weight: 600;
}

.btn:hover {
    background: #0D47A1;
}

.footer-bottom {
    text-align: center;
    padding: 15px;
    color: #6B7280;
}

.upcome-btn {
    margin-top: 20px;
    text-align: center;
}


/* ================== Tablet & Mobile Responsive ================== */

/* ================== Tablet & Mobile Responsive ================== */

/* Tablet ≤ 900px */
@media (max-width: 900px){
    .container{
        display:flex;
        flex-direction: row; /
        flex-wrap: wrap;
        gap:20px;
        justify-content: center;
    }

    .form{
        flex:2 1 60%;
        min-width:280px;
    }

    .cart{
        flex:1 1 35%; 
        min-width:220px;
    }


    .bookcourt img{
        width:90%;
        padding-left:0;
        margin:0 auto 20px;
        display:block;
    }

    .court-box label{
        display:inline-block;
        margin-right:10px;
        margin-bottom:8px;
        font-size:14px;
    }


    .btn{
        font-size:16px;
        padding:10px 0;
        width:100%;
        text-align:center;
    }

    .bookcourt{
        padding:0 15px;
    }
}

/* Mobile ≤ 600px */
@media (max-width: 600px){
    .navbar{
        flex-direction: column;
        align-items:center;
        padding:10px 15px;
    }

    .nav-link{
        flex-direction: column;
        width:100%;
        margin-top:10px;
    }

    .nav-link a{
        width:100%;
        text-align:center;
        padding:10px 0;
        font-size:16px;
    }

    .bookcourt img{
        width:100%;
        margin-bottom:15px;
    }

    .bookcourt h2{
        font-size:20px;
        margin-bottom:15px;
    }


    .container{
        flex-direction: column;
        align-items:center;
        gap:15px;
    }

    .form, .cart{
        width:90%; 
        padding:15px;
    }

    .court-box label{
        display:block;
        margin-bottom:6px;
        font-size:14px;
    }

   
    .btn{
        width:100%;
        font-size:16px;
        padding:12px 0;
    }


    .footer-bottom{
        font-size:12px;
        padding:10px 0;
    }

    .cart{
        text-align:center;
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

<section class="bookcourt">
<h2>🏸 Book Your Court</h2>
<img src="img/court map.webp">

<div class="container">

<!-- LEFT FORM -->
<div class="form">
<h3>Booking Details</h3>
<div class="step">
<label>Select Date</label><br>
<input type="date" id="date">
</div>

<div class="step">
<label>Select Time Slots</label>

<h4>Morning (8:00 - 12:00)</h4>
<div class="court-box">
<label><input type="checkbox" class="time" value="08:00"> 08:00</label>
<label><input type="checkbox" class="time" value="09:00"> 09:00</label>
<label><input type="checkbox" class="time" value="10:00"> 10:00</label>
<label><input type="checkbox" class="time" value="11:00"> 11:00</label>
</div>

<h4>Afternoon (12:00 - 17:00)</h4>
<div class="court-box">
<label><input type="checkbox" class="time" value="12:00"> 12:00</label>
<label><input type="checkbox" class="time" value="13:00"> 13:00</label>
<label><input type="checkbox" class="time" value="14:00"> 14:00</label>
<label><input type="checkbox" class="time" value="15:00"> 15:00</label>
<label><input type="checkbox" class="time" value="16:00"> 16:00</label>
</div>

<h4>Evening (17:00 - 23:00)</h4>
<div class="court-box">
<label><input type="checkbox" class="time" value="17:00"> 17:00</label>
<label><input type="checkbox" class="time" value="18:00"> 18:00</label>
<label><input type="checkbox" class="time" value="19:00"> 19:00</label>
<label><input type="checkbox" class="time" value="20:00"> 20:00</label>
<label><input type="checkbox" class="time" value="21:00"> 21:00</label>
<label><input type="checkbox" class="time" value="22:00"> 22:00</label>
</div>
</div>

<div class="step">
<label>Select Courts</label>
<?php for($i=1;$i<=10;$i++): ?>
<div class="court-box">
<label><input type="checkbox" class="court" data-price="15" value="Court <?= $i ?>"> Court <?= $i ?> (RM15/hr)</label>
</div>
<?php endfor; ?>
</div>

</div>

<!-- RIGHT CART -->
<div class="cart">
<h3>🛒 My Cart</h3>
<p><strong>Selected Courts:</strong></p>
<ul id="selectedCourts"></ul>
<p><strong>Selected Time(s):</strong> <span id="selectedTimes">None</span></p>
<hr>
<h2>Total RM <span id="total">0.00</span></h2>

<div class="upcome-btn">
<form method="post" action="save_booking.php" id="bookingForm">
<input type="hidden" name="date" id="formDate">
<input type="hidden" name="times" id="formTimes">
<input type="hidden" name="courts" id="formCourts">
<input type="hidden" name="total" id="formTotal">
<button type="submit" class="btn">📋 View Upcoming Booking</button>
</form>
</div>
</div>

</div>
</section>

<footer class="footer-bottom">
<p>&copy; 2026 Buddies Badminton Club. All rights reserved.</p>
</footer>

<script>
const courts = document.querySelectorAll(".court");
const times = document.querySelectorAll(".time");

courts.forEach(c=>c.addEventListener("change",calculateTotal));
times.forEach(t=>t.addEventListener("change",calculateTotal));
document.getElementById("date").addEventListener("change",calculateTotal);

function calculateTotal(){
    let selectedCourts = [];
    courts.forEach(c=>{ if(c.checked) selectedCourts.push(c.value); });

    let selectedTimes = [];
    times.forEach(t=>{ if(t.checked) selectedTimes.push(t.value); });

    let total = selectedCourts.length * selectedTimes.length * 15;

    document.getElementById("selectedCourts").innerHTML = selectedCourts.map(c=>`<li>${c}</li>`).join("");
    document.getElementById("selectedTimes").innerText = selectedTimes.length ? selectedTimes.join(", ") : "None";
    document.getElementById("total").innerText = total.toFixed(2);

    document.getElementById("formDate").value = document.getElementById("date").value;
    document.getElementById("formTimes").value = selectedTimes.join(", ");
    document.getElementById("formCourts").value = selectedCourts.join(", ");
    document.getElementById("formTotal").value = total.toFixed(2);
}

</script>

</body>
</html>
