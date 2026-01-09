<?
require_once V_COMPONENTS . "/header.tmpl.php";
?>
<div class="py-4">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="mb-4">
                <a href="index" class="btn btn-primary mt-auto">← Назад к каталогу</a>
                <h2 class="mb-2"><?= htmlspecialchars($book['title']) ?></h2>
                <p class="text-muted mb-3">
                    <strong>Автор:</strong> <?= htmlspecialchars($book['author_name']) ?> |
                    <strong>Жанр:</strong> <?= htmlspecialchars($book['genre_name']) ?>
                    <? if (!empty($book['year'])): ?>
                        | <strong>Год:</strong> <?= $book['year'] ?>
                    <? endif; ?>
                </p>
            </div>

            <? if (!empty($book['cover_image'])): ?>
                <div class="text-center mb-4">
                    <img src="<?= $book['cover_image'] ?>" alt="<?= htmlspecialchars($book['title']) ?>" class="img-fluid"
                        style="max-height: 400px;">
                </div>
            <? endif; ?>

            <div class="book-content bg-white p-4 rounded shadow-sm">
                <?php if (!empty($book['description'])): ?>
                    <div style="font-size: 1.1rem; line-height: 1.8;">
                        <?= nl2br(htmlspecialchars($book['description'])) ?>
                    </div>



                <?php else: ?>
                    <div class="alert alert-info">
                        Содержимое книги пока не добавлено.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?
require_once V_COMPONENTS . "/footer.tmpl.php";
?>