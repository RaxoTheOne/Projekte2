<?php
session_start();

$username = $_POST["username"] ?? '';
$password = $_POST['password'] ?? '';

if ($username == 'Benney'&& $password == 'asdf1234') {
    $_SESSION['Logged_In'] = true;
    header("Location: member_area.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login-Fehler</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <section class="card">
    <h2>Es ist ein Fehler aufgetreten</h2>
    <p>Passwort oder Benutzername ist falsch</p>
    <a href="index.html">Zurück zum Login</a>
    </section>
</body>
</html>