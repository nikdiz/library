<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Библиотека' ?></title>
    <base href="<?= PATH ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/main.css">
</head>

<body>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <header class="col-md-3 col-lg-2 bg-dark text-white vh-100 sticky-top">
                    <div class="d-flex flex-column p-3 h-100">
                        <a href="index" class="text-white text-decoration-none mb-3">
                            <span class="fs-4">📚 Библиотека</span>
                        </a>
                        <hr>
                        <ul class="nav nav-pills flex-column mb-auto">
                            <li class="nav-item">
                                <a href="index"
                                    class="nav-link text-white <?= (!isset($_GET['id']) && !isset($_GET['search'])) ? 'active' : '' ?>">
                                    Каталог
                                </a>
                            </li>
                            <hr>
                            <? if (!isset($_SESSION['user'])): ?>
                                <li class="nav-item">
                                    <a href="auth/login" class="nav-link text-white">Вход</a>
                                </li>
                                <li class="nav-item mb-3">
                                    <a href="auth/register" class="nav-link text-white">Регистрация</a>
                                </li>
                            <? else: ?>
                                <li class="nav-item">
                                    <span class="nav-link text-white fw-semibold">
                                        <?= $_SESSION['user']['name'] ?>
                                    </span>
                                </li>
                                <li class="nav-item mb-3">
                                    <a href="auth/logout" class="nav-link text-white">Выход</a>
                                </li>
                            <? endif; ?>
                            <? if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                                <li class="nav-item">
                                    <a href="books/create" class="nav-link text-white">
                                        ➕ Добавить книгу
                                    </a>
                                </li>
                            <? endif; ?>
                    </div>
                </header>
                <main class="col-md-9 col-lg-10 px-md-4">