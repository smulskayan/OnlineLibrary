<?php
include 'template/header.php';
require_once 'db.php';
mysqli_set_charset($connection, 'utf8mb4');
echo '<h3><a href="form-login.php">Вернуться назад</a></h3>';
?>
</h-right>
</header>
<?php
    if (!empty($_POST))
    {
        $username = $_POST['username_user'];
        $password = $_POST['password_user'];
        if (empty($username) || empty($password))
        {
            echo "<br><p>Не все данные заполнены!</p>";
            die();
        }
    }

    else
    {
        echo "<br><p>Данные для входа отсутствуют!</p><br>";
        die();
    }
    $res = mysqli_query($connection, "SELECT * FROM users WHERE username = '$username'");
    $user = $res->fetch_assoc();

    if($user && $password === $user['password'])
    {
        $_SESSION['user_id'] = $user["id"];
        $_SESSION['username'] = $user["username"];

        header("Location: index.php");
        die;
    }
    else
    {
        echo "Неверный логин или пароль :(";
        echo '<p><a href="form-login.php">Попробовать еще раз!</a></p>';
        echo '<p><a href="index.php">Вернуться на главную страницу</a></p>';
    }
