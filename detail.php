<?php
require_once "functions/data.php";
require_once "functions/template.php";


$movies = getMovies();
$genres = getGenres();

$id = $_GET['id'] ?? null;

if (!$id) {
    http_response_code(400);
    die('Некорректный запрос. Идентификатор фильма не передан.');
}

// Поиск фильма по ID
$movie = searchMoviebyId($movies, $id);

if (!$movie) {
    http_response_code(404);
    die('Фильм не найден.');
}

$title = $movie['title'];
$styles = 'styles_detail.css';
$ageWithPlus = strval($movie['age_restriction']);

$data_page = compact('movie', 'genres', 'title', 'styles', 'ageWithPlus');
echo renderTemplate("templates/detail.php", $data_page);