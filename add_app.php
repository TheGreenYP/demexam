<?php 
    include 'db.php';

    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
    }

    $user_id = $_SESSION['user']['id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $course_name = $_POST['course_name'];
        $start_date = $_POST['start_date'];
        $payment_method = $_POST['payment_method'];

        mysqli_query($db, "INSERT INTO applications (user_id, course_name, start_date, payment_method) VALUES ('$user_id', '$course_name', '$start_date', '$payment_method')");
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
            <p>Новая заявка</p>
        </nav>
    </header>
    <main>
        <form action="add_app.php" method="POST">
            <input type="text" name="course_name" placeholder="Имя курса">
            <input type="date" name="start_date" placeholder="Начало курса">
            <select name="payment_method" id="">
                <option value="Наличными">Наличными</option>
                <option value="По карте">По карте</option>
            </select>
            <input type="submit" value="GO">
        </form>
    </main>
</body>
</html>