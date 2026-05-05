<?php 
    include 'db.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $login = $_POST['login'];
        $password = $_POST['password'];
        $re_password = $_POST['re-password'];
        $fio = $_POST['fio'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];

        $query = "INSERT INTO users (login, password, fio, phone, email) VALUES ('$login', '$password', '$fio', '$phone', '$email')";

        mysqli_query($db, $query);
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
        <form action="register.php" method="POST">
            <input type="text" name="login" placeholder="login">
            <input type="text" name="email" placeholder="email">
            <input type="text" name="fio" placeholder="fio">
            <input type="text" name="phone" placeholder="phone">
            <input type="text" name="password" placeholder="pass">
            <input type="text" name="re-password" placeholder="re-pass">
            <input type="submit" value="РЕГ">
        </form>
    </main>
</body>
</html>