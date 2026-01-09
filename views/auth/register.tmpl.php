<?
require_once V_COMPONENTS . "/header.tmpl.php";
?>
<main class="container py-3">
    <div class="row">
        <div class="col-10">
            <h3><?= $header ?? '' ?></h3>
            <form action="auth/store" method="POST" class="py-3 col-8">
                <div class="mb-3">
                    <label for="name" class="form-label">Имя</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Ваше имя"
                        value="<?= old("name") ?>">
                    <?= isset($validation) ? $validation->listErrors("name") : "" ?>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control <?= !empty($emailError) ? 'is-invalid' : '' ?>" id="email" name="email" placeholder="Ваш email"
                        value="<?= old("email") ?>">
                    <?= isset($validation) ? $validation->listErrors("email") : "" ?>
                    <? if (!empty($emailError)): ?>
                        <div class="invalid-feedback d-block">
                            <?= htmlspecialchars($emailError) ?>
                        </div>
                    <? endif; ?>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Пароль</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Пароль">
                    <?= isset($validation) ? $validation->listErrors("password") : "" ?>
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Подтверждение пароля</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Подтвердите пароль">
                    <?= isset($validation) ? $validation->listErrors("password_confirmation") : "" ?>
                </div>
                <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
                <a href="auth/login" class="btn btn-link">Уже есть аккаунт? Войти</a>
            </form>
        </div>
    </div>
</main>
<?
require_once V_COMPONENTS . "/footer.tmpl.php";
?>