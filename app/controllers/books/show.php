<?
global $db;

$title = "Чтение книги";
$id = (int)($_GET['id'] ?? 0);

$sql = "SELECT 
    b.book_id,
    b.title,
    b.description,
    b.year,
    b.cover_image,
    a.name as author_name,
    a.author_id,
    g.name as genre_name,
    g.genre_id
FROM books b
JOIN authors a ON b.author_id = a.author_id
JOIN genres g ON b.genre_id = g.genre_id
WHERE b.book_id = ?";

$stmt = $db->query($sql, [$id]);
$book = $stmt->fetch();

if (!$book) {
    die('Книга не найдена!');
}

$header = htmlspecialchars($book['title']);

require_once VIEWS . "/books/show.tmpl.php";
?>