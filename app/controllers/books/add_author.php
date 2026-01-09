<?
global $db;
$author_name = trim($_POST['author_name'] ?? '');
if ($author_name !== '') {
    $db->query("INSERT INTO authors (name) VALUES (?)", [$author_name]);
}
$referrer = $_SERVER['HTTP_REFERER'] ?? '/books/create';
header("Location: $referrer");
exit;
?>