<?php

require_once 'database.php';

function getMovies(): array
{
    $connection = getDbConnection();

    // Получение основной информации о фильмах
    $movieSql = "
        SELECT 
            m.ID AS movie_id,
            m.TITLE AS title,
            m.ORIGINAL_TITLE AS original_title,
            m.DESCRIPTION AS description,
            m.DURATION AS duration,
            m.AGE_RESTRICTION AS age_restriction,
            m.RELEASE_DATE AS release_date,
            m.RATING AS rating,
            d.NAME AS director_name
        FROM 
            movie m
        LEFT JOIN 
            director d ON m.DIRECTOR_ID = d.ID
    ";
    $stmt = $connection->prepare($movieSql);
    if (!$stmt) {
        throw new Exception(mysqli_error($connection));
    }
    $stmt->execute();
    $movieResult = $stmt->get_result();

    $movies = [];
    while ($row = $movieResult->fetch_assoc()) {
        $movies[$row['movie_id']] = [
            'id' => $row['movie_id'],
            'title' => $row['title'],
            'original_title' => $row['original_title'],
            'description' => $row['description'],
            'duration' => $row['duration'],
            'age_restriction' => $row['age_restriction'],
            'release_date' => $row['release_date'],
            'rating' => $row['rating'],
            'director' => $row['director_name'],
            'genres' => [],
            'cast' => []
        ];
    }
    $stmt->close();

    // Получение жанров для фильмов
    $genreSql = "
        SELECT 
            mg.MOVIE_ID AS movie_id,
            g.NAME AS genre_name
        FROM 
            movie_genre mg
        LEFT JOIN 
            genre g ON mg.GENRE_ID = g.ID
    ";
    $stmt = $connection->prepare($genreSql);
    if (!$stmt) {
        throw new Exception(mysqli_error($connection));
    }
    $stmt->execute();
    $genreResult = $stmt->get_result();

    while ($row = $genreResult->fetch_assoc()) {
        if (isset($movies[$row['movie_id']])) {
            $movies[$row['movie_id']]['genres'][] = $row['genre_name'];
        }
    }
    $stmt->close();

    // Получение актеров для фильмов
    $actorSql = "
        SELECT 
            ma.MOVIE_ID AS movie_id,
            a.NAME AS actor_name
        FROM 
            movie_actor ma
        LEFT JOIN 
            actor a ON ma.ACTOR_ID = a.ID
    ";
    $stmt = $connection->prepare($actorSql);
    if (!$stmt) {
        throw new Exception(mysqli_error($connection));
    }
    $stmt->execute();
    $actorResult = $stmt->get_result();

    while ($row = $actorResult->fetch_assoc()) {
        if (isset($movies[$row['movie_id']])) {
            $movies[$row['movie_id']]['cast'][] = $row['actor_name'];
        }
    }
    $stmt->close();

    // Преобразуем массив, удаляя дубли
    foreach ($movies as &$movie) {
        $movie['genres'] = array_values(array_unique($movie['genres']));
        $movie['cast'] = array_values(array_unique($movie['cast']));
    }

    return array_values($movies);
}


function getGenres():array
{
    $connection = getDbConnection();

    $sql = "SELECT ID AS id, NAME AS name FROM genre";
    $stmt = $connection->prepare($sql);
    if (!$stmt) {
        throw new Exception((mysqli_error($connection)));
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $genres = [];
    while ($row = $result->fetch_assoc()) {
        $genres[$row['id']] = $row['name'];
    }

    $stmt->close();
    return $genres;
}


function filterMoviesByGenre($selected_genre): array
{
    $connection = getDbConnection();

    $query = "
        SELECT 
            m.ID AS movie_id,
            m.TITLE AS title,
            m.ORIGINAL_TITLE AS original_title,
            m.DESCRIPTION AS description,
            m.DURATION AS duration,
            m.AGE_RESTRICTION AS age_restriction,
            m.RELEASE_DATE AS release_date,
            m.RATING AS rating,
            d.NAME AS director_name
        FROM 
            movie m
        LEFT JOIN 
            director d ON m.DIRECTOR_ID = d.ID
        LEFT JOIN 
            movie_genre mg ON m.ID = mg.MOVIE_ID
        LEFT JOIN 
            genre g ON mg.GENRE_ID = g.ID
        WHERE 
            g.ID = ?
    ";

    $stmt = $connection->prepare($query);
    if (!$stmt) {
        throw new Exception(mysqli_error($connection));
    }

    $stmt->bind_param("s", $selected_genre);
    $stmt->execute();
    $result = $stmt->get_result();

    $filtered_movies = [];
    while ($row = $result->fetch_assoc()) {
        $filtered_movies[$row['movie_id']] = [
            'id' => $row['movie_id'],
            'title' => $row['title'],
            'original_title' => $row['original_title'],
            'description' => $row['description'],
            'duration' => $row['duration'],
            'age_restriction' => $row['age_restriction'],
            'release_date' => $row['release_date'],
            'rating' => $row['rating'],
            'director' => $row['director_name'],
            'genres' => [],
            'cast' => []
        ];
    }
    $stmt->close();

    // Дополняем данные о жанрах и актерах
    return enrichMoviesWithGenresAndActors($filtered_movies, $connection);
}


function enrichMoviesWithGenresAndActors($movies, $connection): array
{
    if (empty($movies)) {
        return [];
    }

    $movieIds = array_keys($movies);

    // Получение жанров
    $genreSql = "
        SELECT 
            mg.MOVIE_ID AS movie_id,
            g.NAME AS genre_name
        FROM 
            movie_genre mg
        LEFT JOIN 
            genre g ON mg.GENRE_ID = g.ID
        WHERE 
            mg.MOVIE_ID IN (" . implode(',', array_fill(0, count($movieIds), '?')) . ")
    ";
    $stmt = $connection->prepare($genreSql);
    $stmt->bind_param(str_repeat('i', count($movieIds)), ...$movieIds);
    $stmt->execute();
    $genreResult = $stmt->get_result();

    while ($row = $genreResult->fetch_assoc()) {
        if (isset($movies[$row['movie_id']])) {
            $movies[$row['movie_id']]['genres'][] = $row['genre_name'];
        }
    }
    $stmt->close();

    // Получение актеров
    $actorSql = "
        SELECT 
            ma.MOVIE_ID AS movie_id,
            a.NAME AS actor_name
        FROM 
            movie_actor ma
        LEFT JOIN 
            actor a ON ma.ACTOR_ID = a.ID
        WHERE 
            ma.MOVIE_ID IN (" . implode(',', array_fill(0, count($movieIds), '?')) . ")
    ";
    $stmt = $connection->prepare($actorSql);
    $stmt->bind_param(str_repeat('i', count($movieIds)), ...$movieIds);
    $stmt->execute();
    $actorResult = $stmt->get_result();

    while ($row = $actorResult->fetch_assoc()) {
        if (isset($movies[$row['movie_id']])) {
            $movies[$row['movie_id']]['cast'][] = $row['actor_name'];
        }
    }
    $stmt->close();

    // Удаление дублей
    foreach ($movies as &$movie) {
        $movie['genres'] = array_values(array_unique($movie['genres']));
        $movie['cast'] = array_values(array_unique($movie['cast']));
    }

    return $movies;
}

function searchMoviebyId($movies, $id): ?array
{
    $movie = null;
    foreach ($movies as $m) {
        if ($m['id'] == $id) {
            $movie = $m;
        }
    }
    return $movie;
}
