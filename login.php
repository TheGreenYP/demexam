<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = $_POST['login'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE login = '$login' AND password = '$password'";

    $res = mysqli_query($db, $query);
    $user = mysqli_fetch_assoc($res);

    if ($user) {
        $_SESSION['user'] = $user;
        if ($login == "Admin") {
            header("Location: admin.php");
        } else {
            header("Location: profile.php");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <nav>
            <a href="login.php">ВХОД</a>
            <a href="register.php">РЕГИСТРАЦИЯ</a>
        </nav>
    </header>
    <main>
        <form action="login.php" method="POST">
            <input type="text" name="login" placeholder="login">
            <input type="text" name="password" placeholder="pass">
            <input type="submit" value="ВХОД">
        </form>
    </main>
</body>

</html>