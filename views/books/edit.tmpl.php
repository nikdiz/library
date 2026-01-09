<? require_once V_COMPONENTS . "/header.tmpl.php"; ?>
<main class="container py-3">
    <div class="row">
        <div class="col-10">
            <a href="index" class="btn btn-primary mb-3">← Назад к каталогу</a>
            <h3>Редактировать книгу</h3>
            <form action="books/update" method="POST" class="py-3">
                <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">
                <div class="mb-3">
                    <label for="title" class="form-label">Название книги</label>
                    <input type="text" class="form-control" id="title" name="title"
                        value="<?= htmlspecialchars($book['title']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="author_id" class="form-label">Автор</label>
                    <div class="input-group">
                        <select class="form-control" id="author_id" name="author_id" required>
                            <option value="" disabled>Выберите автора</option>
                            <? foreach ($authors as $author): ?>
                                <option value="<?= $author['author_id'] ?>" <?= ($author['author_id'] == $book['author_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($author['name']) ?>
                                </option>
                            <? endforeach; ?>
                        </select>
                        <button type="button" class="btn btn-primary"
                            onclick="document.getElementById('add-author').classList.toggle('d-none')">+</button>
                    </div>
                </div>
                <div class="mb-3" id="author-form-block"></div>
                <div class="mb-3">
                    <label for="genre_id" class="form-label">Жанр</label>
                    <div class="input-group">
                        <select class="form-control" id="genre_id" name="genre_id" required>
                            <option value="" disabled>Выберите жанр</option>
                            <? foreach ($genres as $genre): ?>
                                <option value="<?= $genre['genre_id'] ?>" <?= ($genre['genre_id'] == $book['genre_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($genre['name']) ?>
                                </option>
                            <? endforeach; ?>
                        </select>
                        <button type="button" class="btn btn-primary"
                            onclick="document.getElementById('add-genre').classList.toggle('d-none')">+</button>
                    </div>
                </div>
                <div class="mb-3" id="genre-form-block"></div>
                <div class="mb-3">
                    <label for="year" class="form-label">Год</label>
                    <input type="number" class="form-control" id="year" name="year"
                        value="<?= htmlspecialchars($book['year']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Описание</label>
                    <textarea class="form-control" id="description" name="description" rows="3"
                        required><?= htmlspecialchars($book['description']) ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="cover_image" class="form-label">Ссылка на обложку (URL)</label>
                    <input type="url" class="form-control" id="cover_image" name="cover_image"
                        value="<?= isset($book['cover_image']) ? htmlspecialchars($book['cover_image']) : '' ?>">
                    <div class="form-text">Можно использовать прямую ссылку на картинку (jpg, png, webp и т.д.)</div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                </div>
            </form>
            <div class="d-flex gap-2 mt-2">
                <form action="books/destroy" method="POST" style="display:inline;">
                    <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">
                    <button type="submit" class="btn btn-danger" onclick="">Удалить книгу</button>
                </form>
            </div>
            <div id="add-author" class="mt-3 d-none">
                <form action="books/add_author" method="POST" class="d-flex gap-2 align-items-center">
                    <input type="text" name="author_name" class="form-control" placeholder="Новый автор..." required>
                    <button type="submit" class="btn btn-primary btn-sm">Сохранить</button>
                </form>
            </div>
            <div id="add-genre" class="mt-3 d-none">
                <form action="books/add_genre" method="POST" class="d-flex gap-2 align-items-center">
                    <input type="text" name="genre_name" class="form-control" placeholder="Новый жанр..." required>
                    <button type="submit" class="btn btn-primary btn-sm">Сохранить</button>
                </form>
            </div>

            <script>
                document.getElementById('author-form-block').appendChild(
                    document.getElementById('add-author')
                );
                document.getElementById('genre-form-block').appendChild(
                    document.getElementById('add-genre')
                );
            </script>
        </div>
    </div>
</main>
<? require_once V_COMPONENTS . "/footer.tmpl.php"; ?>