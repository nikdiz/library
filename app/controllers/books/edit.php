<?
global $db;

$id = (int)($_GET['id'] ?? 0);

$sql = "SELECT * FROM books WHERE book_id = ?";
$stmt = $db->query($sql, [$id]);
$book = $stmt->fetch();

if (!$book) {
    die('Книга не найдена!');
}

$stmt = $db->query("SELECT author_id, name FROM authors");
$authors = $stmt->fetchAll();

$stmt = $db->query("SELECT genre_id, name FROM genres");
$genres = $stmt->fetchAll();

$title = $header = "Редактировать книгу";

require_once V_BOOKS . "/edit.tmpl.php";
?>