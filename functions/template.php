<?php


function renderTemplate(string $templatePath, array $variables = []): string
{
    if (!file_exists($templatePath)) {
        return '';
    }
    extract($variables); // Извлечение переменных из массива

    ob_start(); // Начало буферизации вывода
    include $templatePath; // Подключение шаблона
    $content =  ob_get_clean(); // Возвращение содержимого буфера вывода
    ob_start();
    include 'templates/layout.php'; // Путь к layout.php
    return ob_get_clean();
}