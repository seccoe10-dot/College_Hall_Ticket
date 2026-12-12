
<?php
// IMPORTANT: No blank line or space before this PHP tag.

ob_start();

session_start();

// Admin Configuration
$admin_username = "admin";
$admin_password = getenv("ADMIN_PASSWORD");

$error = "";

// Logout
if (isset($_GET['logout'])) {

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();

    header("Location: index.php");
    exit;
}

// Login Process
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($admin_password)) {

        $error = "ADMIN_PASSWORD is not configured in Render.";

    } elseif (
        hash_equals($admin_username, $username) &&
        hash_equals($admin_password, $password)
    ) {

        if (session_status() === PHP_SESSION_ACTIVE) {

            session_regenerate_id(true);

            $_SESSION['admin_logged_in'] = true;

            header("Location: index.php");
            exit;
        }

        $error = "Session could not be started.";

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

a {
    text-decoration: none;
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
            autocomplete="username"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Enter Password"
            autocomplete="current-password"
            required
        >

        <button type="submit">ADMIN LOGIN</button>

    </form>

<?php endif; ?>

</div>

</body>
</html>
