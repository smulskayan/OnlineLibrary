<?php
session_start();
define('FULL_NAME', 'Смульская Надежда');
define('NAME', 'Онлайн-библиотека');
?>
<!DOCTYPE html>
<html lang = "ru">
<head>
    <meta charset="UTF-8">
    <title>Онлайн-библиотека</title>
    <link rel="shortcut icon" href="/img/icon.png" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hachi+Maru+Pop&family=JetBrains+Mono:ital,wght@0,100..800;1,100..800&family=Montserrat+Alternates:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/template/style_page.css">
</head>
<body>
<header>
    <h-left>
        <img src="/img/icon.png" width="50" height="50" alt="Лого">
        <?php
        echo '<h2>'. NAME .'</h2>';?>
    </h-left>
    <h-right>
