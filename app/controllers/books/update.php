<?
require_once MODELS . "/Validator.php";

$fillable = ["book_id", "title", "author_id", "genre_id", "year", "description", "cover_image"];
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
    global $db;
    $sql = "UPDATE books SET title = ?, author_id = ?, genre_id = ?, year = ?, description = ?, cover_image = ? WHERE book_id = ?";
    try {
        $db->query($sql, [
            $data['title'],
            $data['author_id'],
            $data['genre_id'],
            $data['year'],
            $data['description'],
            $data['cover_image'],
            $data['book_id']
        ]);
        redirect("");
    } catch (PDOException $e) {
    }
}

require_once VIEWS . "/books/edit.tmpl.php";
?>