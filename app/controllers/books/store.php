<?
require_once MODELS . "/Validator.php";
global $db;

$fillable = ["title", "author_id", "genre_id", "year", "description", "cover_image"];
$data = get_request_data($fillable);

$rules = [
    "title" => ["required" => true],
    "author_id" => ["required" => true],
    "genre_id" => ["required" => true],
    "year" => ["required" => true],
    "description" => ["required" => true],
];

$validation = new Validator();
$validation->validate($data, $rules);

if (empty($validation->getErrors())) {
    $sql = "INSERT INTO books (title, author_id, genre_id, year, description, cover_image) VALUES (?, ?, ?, ?, ?, ?)";
    try {
        $db->query($sql, [
            $data['title'],
            $data['author_id'],
            $data['genre_id'],
            $data['year'],
            $data['description'],
            $data['cover_image']
        ]);
        redirect("");
    } catch (PDOException $e) {
        // обработка ошибок (опционально)
    }
}

require_once V_BOOKS . "/create.tmpl.php";
?>