<?php
include 'template/header.php';
echo '<h3><a href="index.php">Вернуться на главную страницу</a></h3>';
?>
    </h-right>
    </header>
    <h1>Вход</h1>
    <form action="input-login.php" method="POST" class="form">
        <label>
            Логин:
            <input type = 'text' name='username_user' placeholder="Введите логин"/><br><br>
        </label>

        <label>
            Пароль:
            <input type = 'number' name="password_user" placeholder="Введите пароль"/><br><br>
        </label>

        <input type="submit" value="Войти">
    </form>
    </body>
<?php
include 'template/footer.php';?>
