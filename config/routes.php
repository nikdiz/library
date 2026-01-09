<?
$router->get("index", CONTROLLERS . "/books/index.php");
$router->get("", CONTROLLERS . "/books/index.php");
$router->get("auth/register", CONTROLLERS . "/auth/register.php");
$router->post("auth/store", CONTROLLERS . "/auth/store.php");
$router->get("auth/login", CONTROLLERS . "/auth/login.php");
$router->post("auth/authenticate", CONTROLLERS . "/auth/authenticate.php");
$router->get("auth/logout", CONTROLLERS . "/auth/logout.php");
$router->get("books", CONTROLLERS . "/books/show.php");
$router->get("books/create", CONTROLLERS . "/books/create.php");
$router->post("books/store", CONTROLLERS . "/books/store.php");
$router->get("books/edit", CONTROLLERS . "/books/edit.php");
$router->post("books/update", CONTROLLERS . "/books/update.php");
$router->post("books/destroy", CONTROLLERS . "/books/destroy.php");
$router->post("books/add_author", CONTROLLERS . "/books/add_author.php");
$router->post("books/add_genre", CONTROLLERS . "/books/add_genre.php");
?>