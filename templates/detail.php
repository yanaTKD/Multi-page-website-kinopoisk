<div class="movie-details">
    <h1><?= htmlspecialchars($movie['title']) ?></h1>
    <h2>(<?= htmlspecialchars($movie['original_title']) ?>)
        <span class="age"><?= $ageWithPlus . '+' ?></span>
    </h2>
    <hr>
    <div class="movie-info">
        <img src="images/<?= htmlspecialchars($movie['id']) ?>.jpg" alt="<?= htmlspecialchars($movie['title']) ?>">
        <div class="info">
            <div class="rating">
                <div class="stars">
                    <?php for ($i = 0; $i < floor($movie['rating']); $i++): ?>
                        <div class="filled"></div>
                    <?php endfor; ?>
                    <?php for ($i = 0; $i < 10 - floor($movie['rating']); $i++): ?>
                        <div class="empty"></div>
                    <?php endfor; ?>
                </div>
                <span class="score"><?= $movie['rating'] ?></span>
            </div>

            <p><strong>О фильме</strong></p>
            <div class="info-row">
                <div class="label">Год производства:</div>
                <div class="value"><?= $movie['release_date'] ?></div>
            </div>
            <div class="info-row">
                <div class="label">Режиссеры:</div>
                <div class="value"><?= htmlspecialchars($movie['director']) ?></div>
            </div>
            <div class="info-row">
                <div class="label">В главных ролях:</div>
                <div class="value"><?= htmlspecialchars(implode(", ", $movie['cast'])) ?></div>
            </div>
            <div class="info-row">
                <div class="label">Жанры:</div>
                <div class="value">
                    <?php
                    $movieGenres = array_map(
                        fn($genreKey) => $genres[$genreKey] ?? $genreKey,
                        $movie['genres']
                    );
                    echo implode(", ", $movieGenres);
                    ?>
                </div>
            </div>

            <p><strong>Описание</strong></p>
            <p><?= htmlspecialchars($movie['description']) ?></p>
        </div>
    </div>
</div>
<?php
