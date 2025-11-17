<?php
    $host = "OnlineLibrary_db";
    $user = "db";
    $pass = "db";
    $dbname = "db";

    $connection = mysqli_connect($host, $user, $pass, $dbname);

    if (!$connection)
    {
        die("Ошибка подключения: " . mysqli_connect_error());
    }

    //echo "Подключение успешно!<br>";

    // Подключение файла: require_once 'db.php';