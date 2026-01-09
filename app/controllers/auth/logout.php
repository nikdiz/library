<?
if (isset($_COOKIE['remember_user'])) {
    setcookie("remember_user", "", time() - 3600, "/");
}

unset($_SESSION['user']);
redirect();
?>