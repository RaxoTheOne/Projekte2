<?php
session_start();

if (!isset($_SESSION['Logged_In']) || $_SESSION['Logged_In'] !== true) {
    header("Location: index.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <section class="card">
        <h2>Member Area!</h2>
        <p>Willkommen im geheimen Bereich</p>
        <a href="logout.php">Logout</a>
    </section>
</body>

</html>