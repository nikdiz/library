<?
global $db;

$title = "Библиотека";
$header = "Каталог книг";

$stmt = $db->query("SELECT genre_id, name FROM genres");
$genres = $stmt->fetchAll();

$search = isset($_GET['search']) ? prep(trim($_GET['search'])) : '';
$selected_genre = isset($_GET['search_genre']) ? (int) $_GET['search_genre'] : 0;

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
JOIN genres g ON b.genre_id = g.genre_id";

$params = [];
$filter = [];

if (!empty($search)) {
    $filter[] = "(b.title LIKE ? OR a.name LIKE ? OR g.name LIKE ?)";
    $searchPattern = "%{$search}%";
    $params = [$searchPattern, $searchPattern, $searchPattern];
}

if ($selected_genre > 0) {
    $filter[] = "g.genre_id = ?";
    $params[] = $selected_genre;
}

if ($filter) {
    $sql .= " WHERE " . implode(" AND ", $filter);
}

$sql .= " ORDER BY b.created_at DESC";

$stmt = $db->query($sql, $params);
$books = $stmt->fetchAll();

require_once VIEWS . "/books/index.tmpl.php";
?>