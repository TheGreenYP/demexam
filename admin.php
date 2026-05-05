<?php 
    include 'db.php';

    if ($_SESSION['user']['login'] !== "Admin") {
        header("Location: login.php");
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $status = $_POST['status'];
        $app_id = $_POST['app_id'];

        mysqli_query($db, "UPDATE applications SET status = '$status' WHERE id = '$app_id'");
    }

    $res = mysqli_query($db, "SELECT a.*, u.fio FROM applications a JOIN users u ON a.user_id = u.id");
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
            <p>АДМИН ПАНЕЛЬ</p>
        </nav>
    </header>
    <main>
        <table>
            <tr>
            <th>Студент</th>
            <th>Курс</th>
            <th>Статус</th>
            <th>Действие</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($res)) : ?>
        <tr>
            <th><?php echo $row['fio']; ?></th>
            <th><?php echo $row['course_name'] ?></th>
            <th><?php echo $row['status'] ?></th>
            <th><?php echo $row['id'] ?></th>
            <th>
                <form action="admin.php" method="POST">
                    <input type="hidden" name="app_id" value="<?php $row['id'] ?>">
                    <select name="status" id="">
                        <option value="Обучение идет">Обучение идет</option>
                        <option value="Обучение окончено">Обучение окончено</option>
                    </select>
                    <input type="submit" value="GO">
                </form>
            </th>
        </tr>
        <?php endwhile; ?>
        </table>
    </main>
</body>
</html>