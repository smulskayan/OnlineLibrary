<?php
    include 'template/header.php';
    require_once 'db.php';
    mysqli_set_charset($connection, 'utf8mb4');
echo '<h3><a href="form-registration.php">Вернуться назад</a></h3>';
?>
</h-right>
</header>
<?php
    if (!empty($_POST))
    {
        $name = $_POST['name_user'];
        $last_name = $_POST['last_name_user'];
        $username = $_POST['username_user'];
        $password = $_POST['password_user'];
        if (empty($name) || empty($last_name) || empty($username) || empty($password))
        {
            echo "<br><p>Не все данные заполнены!</p>";
            die();
        }
    }
    else
    {
        echo "<br><p>Данные для регистрации отсутствуют!</p<br>";
        die();
    }
    $sql = "INSERT INTO users (name, last_name, username, password)
        VALUES ('$name', '$last_name', '$username', '$password')";
    if (mysqli_query($connection, $sql))
    {
        $user_id = mysqli_insert_id($connection);
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;

        header("Location: index.php");
        die;
    }
    else
    {
        echo "Ошибка: " . mysqli_error($connection);
    };?>