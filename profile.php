<?php 
    include 'db.php';

    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
    }

    $user_id = $_SESSION['user']['id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $app_id = $_POST['app_id'];
        $review = $_POST['review'];

        mysqli_query($db, "UPDATE applications SET review = '$review' WHERE id = '$app_id'");
    }

    $apps = mysqli_query($db, "SELECT * FROM applications WHERE user_id = '$user_id'");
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
            <p>Мои заявы: <?php echo $_SESSION['user']['fio'] . "<br> Ваш ID: " . $_SESSION['user']['id'];?></p>
        </nav>
    </header>
    <main>
        <table>
            <tr><th>Курс</th><th>Дата</th><th>Статус</th><th>Отзыв</th></tr>
            <?php 
                while ($row = mysqli_fetch_assoc($apps)) :
            ?>
            <tr>
                <td><?php echo $row['course_name'] ?></td>
                <td><?php echo $row['start_date'] ?></td>
                <td><?php echo $row['status'] ?></td>
                <td>
                    <form action="profile.php" method="POST">
                        <input type="hidden" name="app_id" value="<?php echo $row['id'] ?>">
                        <input type="text" name="review" value="<?php echo $row['review'] ?>">
                        <input type="submit" value="GO">
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </main>
</body>
</html>