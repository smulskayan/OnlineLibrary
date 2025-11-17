<?php
    include 'template/header.php';
    require_once 'db.php';
    if (!empty($_SESSION))
    {
        echo "<h3>Привет, {$_SESSION['username']}!</h3>";
        echo '<h3><a href="form-book.php" >Добавить книгу</a></h3>';
        echo '<h3><a href="logout.php">Выйти</a></h3>';
    }
    else
    {
        echo '<h3><a href="form-registration.php">Регистрация</a></h3>';
        echo '<h3><a href="form-login.php">Вход</a></h3>';
    }
?>
    </h-right>
</header>
<?php
    $result = mysqli_query($connection,"SELECT * FROM books");
    echo "<h1>Все книги</h1>";
    if (!empty($_COOKIE['last_book']) && !empty($_SESSION))
    {
        $name = json_decode($_COOKIE['last_book']);
        echo "<h2>Последняя добавленная книга: «{$name}»</h2>";
    }
?>
<div class="books-container">
    <?php
        while ($row = mysqli_fetch_assoc($result))
        {
    ?>
    <div class = 'book'>
        <div class = 'img-book'>
            <img src="/img/open-book.png" height="80%" alt="Книга">
        </div>
        <div class = 'info-book'>
            <?php
                echo "<p>«{$row['name']}»<br>
                {$row['author']}<br>
                {$row['price']} ₽ </p>";
            ?>
        </div>
    </div>
    <?php
        }
    ?>
</div>
<?php
include 'template/footer.php';?>


