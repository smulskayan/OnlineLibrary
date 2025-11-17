<?php
include 'template/header.php';

echo '<h3><a href="index.php">Вернуться на главную страницу</a></h3>';
?>
</h-right>
</header>
<body>
    <h1>Добавление книги</h1>
    <form action="input-book.php" method="POST" class="form">
    <label>
        Название книги:
        <input type = 'text' name='name_book' placeholder="Введите название"/><br><br>
    </label>

    <label>
        Автор:
        <input type = 'text' name='author_book' placeholder="Введите автора"/><br><br>
    </label>

    <label>
        Цена:
        <input type = 'number' name="price_book" placeholder="Введите цену"/><br><br>
    </label>

    <input type="submit" value="Добавить">
    </form>
</body>
<?php
include 'template/footer.php';?>