<?
global $db;
$genre_name = trim($_POST['genre_name'] ?? '');
if ($genre_name !== '') {
    $db->query("INSERT INTO genres (name) VALUES (?)", [$genre_name]);
}
$referrer = $_SERVER['HTTP_REFERER'] ?? '/books/create';
header("Location: $referrer");
exit;
?>