<?php
session_start();
require_once 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'All fields are required';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        $statement = $db->prepare("SELECT * FROM users WHERE email = :email");
        $statement->execute(['email' => $email]);

        if ($statement->rowCount() > 0) {
            $error = 'Email already exists';
        } else {

            
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            
            $statement = $db->prepare(
                "INSERT INTO users (name, email, password, role)
                 VALUES (:name, :email, :password, :role)"
            );

            $statement->execute([
                'name' => $name,
                'email' => $email,
                'password' => $hashed_password,
                'role' => 'user'
            ]);

            $success = 'Account created successfully! You can login now.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up</title>

<style>
/* =========================
   Base / Desktop
   ========================= */
body {
    font-family: Arial, sans-serif;
    max-width: 400px;
    margin: 50px auto;
    padding: 20px;
    background: linear-gradient(135deg, #E3F2FD, #BBDEFB);
}

.page-wrapper {
    width: 100%;
}

img{
    display: block;
    margin: 0 auto 15px auto;
    max-width: 140px;
    border-radius: 50%;
    background-color: white;
    padding: 10px;
}

.card{
    background-color: white;
    border-radius: 14px;
    padding: 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}

h2{
    text-align: center;
    color: #1565C0;
}

p{
    text-align: center;
    color: #555;
    font-size: 14px;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #1565C0;
}

input[type="text"],
input[type="email"],
input[type="password"] {
    width: 100%;
    height: 42px;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    box-sizing: border-box;
}

button {
    width: 100%;
    padding: 12px;
    background-color: #64B5F6;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
}

button:hover {
    background-color: #42A5F5;
}

.error {
    color: #D32F2F;
    text-align: center;
    margin-bottom: 10px;
}

.success{
    color: #2E7D32;
    text-align: center;
    margin-bottom: 10px;
}

.link {
    text-align: center;
    margin-top: 15px;
}

.link a {
    color: #1565C0;
    font-weight: bold;
    text-decoration: none;
}

.footer{
    text-align: center;
    font-size: 12px;
    color: #999;
    margin-top: 20px;
}

/* =========================
   Tablet & Mobile 
   ========================= */
@media (max-width: 900px) {
    body {
        max-width: 100%;
        min-height: 100vh;
        margin: 0;
        background: linear-gradient(135deg, #E3F2FD, #BBDEFB);
    }

    .page-wrapper {
        min-height: 100vh;
        padding: 40px 20px;
        box-sizing: border-box;

        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 12px;
    }

    .card {
        width: 100%;
        max-width: 380px;
    }
}

/* =========================
   Mobile 
   ========================= */
@media (max-width: 600px) {
    img {
        max-width: 110px;
        margin-bottom: 10px;
    }

    .card {
        padding: 18px;
    }

    h2 {
        font-size: 20px;
    }

    p {
        font-size: 13px;
    }

    button {
        padding: 14px;
        font-size: 15px;
    }

    .footer {
        margin-top: 14px;
        font-size: 11px;
    }
}
</style>

</head>

<body>
<div class="page-wrapper">

    <img src="img/courtlogo.jpg" alt="Logo">
    <p>Book courts • Join games • Play more 🏸</p>

    <div class="card">
        <h2>Sign Up</h2>
        <p>Create your badminton club account</p>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>
            </div>

            <button type="submit">Create Account</button>
        </form>

        <div class="link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>

    <p class="footer">© 2026 Badminton Club System</p>

</div>
</body>
</html>
