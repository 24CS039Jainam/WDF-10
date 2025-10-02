<?php
session_start();

$timeout = 300; 
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=1");
    exit();
}
$_SESSION['last_activity'] = time();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #7c89d7ff, #a0d8f6ff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #fff;
        }
        .dashboard {
            background: rgba(172, 62, 62, 0.1);
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
            width: 400px;
        }
        h2 {
            margin-bottom: 20px;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            border-radius: 6px;
            background: #ff4757;
            color: #fff;
            text-decoration: none;
            transition: 0.3s;
        }
        a:hover {
            background: #e84118;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <h2>🎉 Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
        <p>This is your protected dashboard.</p>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
