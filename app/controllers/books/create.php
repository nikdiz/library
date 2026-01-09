<?
global $db;

$stmt = $db->query("SELECT author_id, name FROM authors");
$authors = $stmt->fetchAll();

$stmt = $db->query("SELECT genre_id, name FROM genres");
$genres = $stmt->fetchAll();

$title = $header = "Добавить книгу";
require_once V_BOOKS . "/create.tmpl.php";
?>