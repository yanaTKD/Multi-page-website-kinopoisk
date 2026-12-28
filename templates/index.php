<div class="movie-grid">
    <?php foreach ($movies as $movie): ?>
        <div class="movie-card">
            <div class="poster">
                <img src="images/<?= htmlspecialchars($movie['id']) ?>.jpg" alt="<?= htmlspecialchars($movie['title']) ?>">
                <a href="detail.php?id=<?= urlencode($movie['id']) ?>" class="details-button">Подробнее</a>
            </div>
            <div class="movie-info">
                <h2><?= htmlspecialchars($movie['title']) ?></h2>
                <p class="english-title"><?= htmlspecialchars($movie['original_title']) ?></p>
                <p><?= htmlspecialchars(mb_strlen($movie['description']) > 200
                        ? mb_substr($movie['description'], 0, 200) . '...'
                        : $movie['description']) ?></p>
                <div class="info-line">
                    <p class="time"><img src="images/clock.png" alt="clock"><?= $movie['duration'] ?> мин.</p>
                    <p class="genre">
                        <?php
                        $movieGenres = array_map(
                            fn($genreKey) => $genres[$genreKey] ?? $genreKey,
                            $movie['genres']
                        );
                        echo mb_strtoupper(implode(", ", $movieGenres));
                        ?>
                    </p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>