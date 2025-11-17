<?php

    require_once '../db.php';

    $sql = 'CREATE TABLE IF NOT EXISTS users (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    last_name VARCHAR(255) NOT NULL,
    password SMALLINT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP)';

    if (mysqli_query($connection, $sql))
    {
        echo "Таблица 'users' создана!<br>";
    }
    else{
        echo "Ошибка  создании таблицы: " . mysqli_error($connection);
    }

    mysqli_close($connection);

    // UNSIGNED: беззнаковый
    // ZERROFIL: заполнения числовыъ значений нулями, до указанной ширины
    // Возможно сочетание этих элементов
