<?php
require_once "functions/data.php";
require_once "functions/template.php";

$genres = getGenres(); // Получаем все жанры
if (empty($genres)) {
    die('Жанры не найдены.');
}

$selected_genre = $_GET['genre'] ?? null;
$movies = $selected_genre ? filterMoviesByGenre($selected_genre) : getMovies();

$title = 'Bitflix'; // Название страницы
$styles = 'styles.css'; // Путь к стилям для index.php

$data_page = compact('movies', 'genres', 'selected_genre', 'title', 'styles');
echo renderTemplate("templates/index.php", $data_page);
