<?
session_start();

require_once dirname(__DIR__) . "/config/config.php";
require_once MODELS . "/helpers.php";

$db_config = require CONFIG . "/db.php";
require_once MODELS . "/DB.php";
$db = new DB($db_config);

if (!isset($_SESSION['user']) && isset($_COOKIE['remember_user'])) {
    $cookie_data = base64_decode($_COOKIE['remember_user']);
    list($user_id, $user_email) = explode(':', $cookie_data);

    $sql = "SELECT * FROM users WHERE id = ? AND email = ? LIMIT 1";
    $stmt = $db->query($sql, [(int) $user_id, $user_email]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'created_at' => $user['created_at']
        ];
    } else {
        setcookie("remember_user", "", time() - 3600, "/");
    }
}

require_once MODELS . "/Router.php";
$router = new Router();
require_once CONFIG . "/routes.php";

$router->match();