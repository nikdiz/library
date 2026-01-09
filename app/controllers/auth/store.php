<?
require_once MODELS . "/Validator.php";

$fillable = ["name", "email", "password", "password_confirmation"];
$data = get_request_data($fillable);

$rules = [
    "name" => [
        "required" => true,
        "min" => 2,
        "max" => 50
    ],
    "email" => [
        "required" => true,
        "email" => true
    ],
    "password" => [
        "required" => true,
        "min" => 6
    ],
    "password_confirmation" => [
        "required" => true,
        "match" => "password"
    ]
];

$validator = new Validator();
$validation = $validator->validate($data, $rules);

if (empty($validation->getErrors())) {
    global $db;

    $sql = "SELECT id FROM users WHERE email = ? LIMIT 1";
    $stmt = $db->query($sql, [$data['email']]);
    $existing = $stmt->fetch();

    if ($existing) {
        $validation->addErrorManually("email", "Пользователь с таким email уже существует");
    } else {
        $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
        $sql = "INSERT INTO `users`(`name`, `email`, `password`, `created_at`) VALUES (?,?,?,NOW())";
        try {
            $db->query($sql, [$data['name'], $data['email'], $hashed_password]);
            redirect("login");
        } catch (PDOException $e) {
            $validation->addErrorManually("email", "Произошла ошибка при регистрации");
        }
    }
}

require_once VIEWS . "/auth/register.tmpl.php";
?>