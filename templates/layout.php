<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Bitflix') ?></title>
    <link rel="stylesheet" href="reset.css">
    <link rel="stylesheet" href="<?= htmlspecialchars($styles ?? 'styles.css') ?>">
</head>
<body>
<div class="sidebar">
    <h1 class="logo">
        <a href="./index.php"><img src="/images/Group%204.svg" alt="LOGO"></a>
    </h1>
    <nav class="container">
        <div class="items">
            <a href="./index.php">ГЛАВНАЯ</a>
            <hr>
        </div>
        <?php if (!empty($genres)): ?>
            <?php foreach ($genres as $genre_key => $genre_name): ?>
                <div class="items">
                    <a href="./index.php?genre=<?= urlencode($genre_key) ?>"><?= mb_strtoupper($genre_name) ?></a>
                    <hr>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="items">
                <p>Жанры не найдены</p>
            </div>
        <?php endif; ?>
        <div class="items"><a href="../favorites.php">ИЗБРАННОЕ</a></div>
    </nav>
</div>
<div class="main-content">
    <div class="header-bar">
        <input type="text" placeholder="Поиск по каталогу...">
        <button class="search-button">Искать</button>
        <button class="add-film"><a href="../add_film.php">Добавить фильм</a></button>
    </div>
    <?= $content ?>
</div>
</body>
</html>
