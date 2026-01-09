<?
global $db;

$book_id = (int)($_POST['book_id'] ?? 0);
if ($book_id) {
    $db->query("DELETE FROM books WHERE book_id = ?", [$book_id]);
}
redirect("");
?>