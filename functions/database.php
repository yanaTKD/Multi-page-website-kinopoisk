<?php

require_once 'config_service.php';
function getDbConnection(): object
{

    static $connection = null;

    if ($connection === null)
    {
        $host = option('DB_HOST');
        $user = option('DB_USER');
        $password = option('DB_PASSWORD');
        $dbname = option('DB_NAME');

        // Подключение к базе данных
        $connection = mysqli_init();
        $connected = mysqli_real_connect($connection, $host, $user, $password, $dbname);

        // Проверка подключения
        if (!$connected) {
            $error = mysqli_connect_errno() . ': ' . mysqli_connect_error();
            throw new Exception($error);
        }

        // Установка кодировки
        $encodingResult = mysqli_set_charset($connection, "utf8");
        if (!$encodingResult) {
            throw new Exception (mysqli_error($connection));
        }
    }
    return $connection;
}