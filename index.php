
<?php
// Start output buffering
ob_start();

// PHP Session Configuration
ini_set('session.use_only_cookies', '1');
ini_set('session.use_strict_mode', '1');

// Use Render temporary storage
session_save_path(sys_get_temp_dir());

// Session Cookie Settings
$is_https = (
    isset($_SERVER['HTTPS']) &&
    $_SERVER['HTTPS'] !== 'off'
) || (
    isset($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
    $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https'
);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $is_https,
    'httponly' => true,
    'samesite' => 'Lax'
]);

// Start Session
if (!session_start()) {
    error_log("College Portal: PHP Session failed to start.");
    http_response_code(500);
    exit("Session Error: Unable to start PHP session. Please check Render server logs.");
}

// Admin Configuration
$admin_username = "admin";
$admin_password = getenv("ADMIN_PASSWORD");

$error = "";

// Logout
if (isset($_GET['logout'])) {

    $_SESSION = [];

    session_destroy();

    header("Location: index.php");
    exit;
}

// Login Process
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$admin_password) {

        $error = "ADMIN_PASSWORD not configured in Render.";

    } elseif (
        hash_equals($admin_username, $username) &&
        hash_equals($admin_password, $password)
    ) {

        if (session_status() === PHP_SESSION_ACTIVE) {

            session_regenerate_id(true);

            $_SESSION['admin_logged_in'] = true;

            header("Location: index.php");
            exit;

        } else {
            $error = "Session is not active.";
        }

    } else {

        $error = "Invalid Username or Password!";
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
    width: 400px;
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
}

.subtitle {
    color: #777;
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
    padding: 14px;
    background: #173b70;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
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

    <h2>College Admin Dashboard</h2>

    <p class="success">Login Successful!</p>

    <p>Welcome to College Examination Portal.</p>

    <hr>

    <h3>Administration</h3>

    <p>Student Details</p>
    <p>Exam Details</p>
    <p>Hall Ticket Generation</p>
    <p>PDF Download</p>

    <a href="index.php?logout=1">
        <button type="button">Logout</button>
    </a>

<?php else: ?>

    <div class="logo">🎓</div>

    <h2>College Admin Login</h2>

    <p class="subtitle">College Examination Portal</p>

    <?php if ($error): ?>
        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="index.php">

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
