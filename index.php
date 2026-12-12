
<?php
session_start();

// Admin Login Configuration
$admin_username = "admin";
$admin_password = getenv("ADMIN_PASSWORD");

// Logout
if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header("Location: index.php");
    exit;
}

// CSRF Protection
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = "";

// Login Process
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $error = "Invalid request. Please try again.";

    } elseif (!$admin_password) {
        $error = "Admin password not configured in Render.";

    } else {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (
            hash_equals($admin_username, $username) &&
            hash_equals($admin_password, $password)
        ) {
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;

            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid Username or Password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>College Examination Portal</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#123b70,#2675b9);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-box {
    background: white;
    width: 380px;
    max-width: 92%;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 8px 25px #0003;
    text-align: center;
}

.logo {
    font-size: 45px;
}

h2 {
    color: #173b70;
    margin-bottom: 8px;
}

.subtitle {
    color: #777;
    margin-bottom: 25px;
}

input {
    width: 100%;
    padding: 13px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
}

button {
    width: 100%;
    padding: 13px;
    background: #173b70;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 12px;
}

button:hover {
    background: #24599c;
}

.error {
    color: red;
    background: #ffeaea;
    padding: 10px;
    border-radius: 5px;
}

.success {
    color: green;
}
</style>
</head>

<body>

<div class="login-box">

<?php if (!empty($_SESSION['admin_logged_in'])): ?>

    <div class="logo">🎓</div>

    <h2>Admin Dashboard</h2>

    <p class="success">Login Successful!</p>

    <p>Welcome to College Examination Portal.</p>

    <hr>

    <p>College Administration</p>

    <a href="index.php?logout=1">
        <button type="button">Logout</button>
    </a>

<?php else: ?>

    <div class="logo">🎓</div>

    <h2>College Admin Login</h2>

    <p class="subtitle">
        College Examination Portal
    </p>

    <?php if ($error): ?>
        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

        <input
            type="text"
            name="username"
            placeholder="Enter Username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Enter Password"
            required
        >

        <button type="submit">ADMIN LOGIN</button>

    </form>

<?php endif; ?>

</div>

</body>
</html>
