<?
require_once MODELS . "/Validator.php";

$fillable = ["email", "password", "remember"];
$data = get_request_data($fillable);

$rules = [
    "email" => [
        "required" => true,
        "email" => true
    ],
    "password" => [
        "required" => true
    ]
];

$validator = new Validator();
$validation = $validator->validate($data, $rules);

if (empty($validation->getErrors())) {
    global $db;

    $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
    $stmt = $db->query($sql, [$data['email']]);
    $user = $stmt->fetch();

    if ($user && password_verify($data['password'], $user['password'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'] ?? 'user',
            'created_at' => $user['created_at']
        ];

        if (isset($data['remember']) && $data['remember']) {
            $cookie_value = base64_encode($user['id'] . ':' . $user['email']);
            setcookie("remember_user", $cookie_value, time() + (86400 * 30), "/");
        }

        redirect();
    } else {
        $validation->addErrorManually("password", "Неверный email или пароль");
    }
}

$title = $header = "Вход";
require_once VIEWS . "/auth/login.tmpl.php";