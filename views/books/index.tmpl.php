<?
require_once V_COMPONENTS . "/header.tmpl.php";
?>
<main class="container py-3">
    <div class="row">
        <div class="col-12">
            <h3 class="mb-4"><?= $header ?? '' ?></h3>
            <form action="index" method="GET" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="search" placeholder="Поиск по названию или автору"
                            value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                    </div>
                    <div class="col-md-4">
                        <select name="search_genre" class="form-control">
                            <option value="0">Все жанры</option>
                            <?php foreach ($genres as $genre): ?>
                                <option value="<?= $genre['genre_id'] ?>" <?= (isset($_GET['search_genre']) && $_GET['search_genre'] == $genre['genre_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($genre['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Поиск</button>
                    </div>
                </div>
            </form>

            <? if (!empty($_GET['search'])): ?>
                <div class="alert alert-info">
                    Результаты поиска по запросу: <strong>"<?= htmlspecialchars($_GET['search']) ?>"</strong>
                    <? if (empty($books)): ?>
                        <br>Ничего не найдено.
                    <? else: ?>
                        <br>Найдено книг: <?= count($books) ?>
                    <? endif; ?>
                </div>
            <? endif; ?>
            <div class="row">
                <? foreach ($books as $book): ?>
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="card h-100" >
                            <? if (!empty($book['cover_image'])): ?>
                                <img src="<?= htmlspecialchars($book['cover_image']) ?>" class="card-img-top"
                                    alt="<?= htmlspecialchars($book['title']) ?>" style="height: 500px; object-fit: cover;">
                            <? else: ?>
                                <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center"
                                    style="height: 300px;">
                                    <span class="text-white">Нет обложки</span>
                                </div>
                            <? endif; ?>

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= htmlspecialchars($book['title']) ?></h5>
                                <p class="card-text text-muted">
                                    <strong>Автор:</strong> <?= htmlspecialchars($book['author_name']) ?><br>
                                    <strong>Жанр:</strong> <?= htmlspecialchars($book['genre_name']) ?>
                                </p>
                                <a href="books/?id=<?= $book['book_id'] ?>" class="btn btn-primary mt-auto mb-2">Читать</a>
                                <? if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                                    <a href="books/edit?id=<?= $book['book_id'] ?>"
                                        class="btn btn-secondary mt-auto">Изменить</a>
                                <? endif; ?>
                            </div>
                        </div>
                    </div>
                <? endforeach; ?>
            </div>
        </div>
    </div>
</main>
<?
require_once V_COMPONENTS . "/footer.tmpl.php";
?>