<?php
include 'template/header.php';
require_once 'db.php';
mysqli_set_charset($connection, 'utf8mb4');
echo '<h3><a href="form-book.php">Вернуться назад</a></h3>';
?>
    </h-right>
    </header>
<?php
    if (!empty($_POST))
    {
        $name = $_POST['name_book'];
        $author = $_POST['author_book'];
        $price = $_POST['price_book'];
        if (empty($name) || empty($author) || empty($price))
        {
            echo "<br><p>Не все данные заполнены!</p>";
            die();
        }
        $books[] = $name;
    }
    else
    {
        echo "<br><p>Данные для создания книги отсутствуют!</p>";
        die();
    }

    $sql = "INSERT INTO books (name, author, price)
    VALUES ('$name', '$author', '$price')";

    if (mysqli_query($connection, $sql))
    {
        setcookie('last_book', json_encode($name), time() + 3600, "/");
        header("Location: index.php");
        die;
    }
    else
    {
        echo "Ошибка: " . mysqli_error($connection);
        echo '<p><a href="form-book.php">Добавить книгу</a></p>';
        echo '<p><a href="index.php">Вернуться на главную страницу</a></p>';
    };