<?php
session_start();
require_once 'db.php';

$error = '';

if (!empty($_SESSION['authenticated']) && $_SESSION['authenticated'] === true) {
    header(
        'Location: ' .
        (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'
            ? 'admin_dashboard.php'
            : 'index.php')
    );
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'All fields are required';
    } else {
        $stmt = $db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['authenticated'] = true;
            $_SESSION['role']          = $user['role'];
            $_SESSION['user_id']       = $user['user_id'];
            $_SESSION['email']         = $user['email'];

            header(
                'Location: ' .
                ($user['role'] === 'admin'
                    ? 'admin_dashboard.php'
                    : 'index.php')
            );
            exit;
        }

        $error = 'Invalid email or password';
        $_SESSION = [];
        session_destroy();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<style>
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

img {
    display: block;
    margin: 0 auto 15px;
    max-width: 140px;
    border-radius: 50%;
    background: #fff;
    padding: 10px;
}

.card {
    background: #fff;
    border-radius: 14px;
    padding: 25px; 
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
}

h2 {
    text-align: center;
    color: #1565C0;
}

p {
    text-align: center;
    font-size: 14px;
    color: #555;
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

input[type="email"],
input[type="password"] {
    width: 100%;
    height: 42px;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    box-sizing: border-box;
}

.show-password {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 6px;
    font-size: 13px;
    color: #555;
}


.show-password input[type="checkbox"] {
    transform: scale(1);
}

button {
    width: 100%;
    padding: 12px;
    background: #64B5F6;
    border: none;
    border-radius: 8px;
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #42A5F5;
}

.error {
    color: #D32F2F;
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

.footer {
    text-align: center;
    font-size: 12px;
    color: #999;
    margin-top: 20px;
}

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


@media (max-width: 600px) {
    img {
        max-width: 110px;
        margin-bottom: 10px;
    }

    .footer {
        margin-top: 14px;
        font-size: 11px;
    }
}
</style>

<script>
function togglePassword() {
    const pwd = document.getElementById('password');
    pwd.type = pwd.type === 'password' ? 'text' : 'password';
}
</script>
</head>

<body>

<div class="page-wrapper">

    <img src="img/courtlogo.jpg" alt="Logo">
    <p>Book courts • Join games • Play more 🏸</p>

    <div class="card">
        <h2>Login</h2>
        <p>Enter your credentials</p>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" id="password" name="password" required>

                <div class="show-password">
                    <input type="checkbox" onclick="togglePassword()">
                    <span>Show password</span>
                </div>
            </div>

            <button type="submit">Login</button>
        </form>

        <div class="link">
            Don't have an account?
            <a href="signup.php">Sign up here</a>
        </div>
    </div>

    <p class="footer">© 2026 Badminton Club System</p>

</div>

</body>
</html>
