<?php
include 'template/header.php';
echo '<h3><a href="index.php">Вернуться на главную страницу</a></h3>';
?>
</h-right>
</header>
<body>
<h1>Регистрация</h1>
<form action="input-registration.php" method="POST" class="form">
    <label>
        Имя:
        <input type = 'text' name='name_user' placeholder="Введите имя"/><br><br>
    </label>

    <label>
        Фамилия:
        <input type = 'text' name='last_name_user' placeholder="Введите фамилию"/><br><br>
    </label>

    <label>
        Логин:
        <input type = 'text' name='username_user' placeholder="Введите логин"/><br><br>
    </label>

    <label>
        Пароль:
        <input type = 'number' name="password_user" placeholder="Введите пароль"/><br><br>
    </label>
    <input type="submit" value="Зарегистрироваться">
</form>
<?php
include 'template/footer.php';?>

