<?
require_once V_COMPONENTS . "/header.tmpl.php";
?>
<main class="container py-3">
    <div class="row">
        <div class="col-10">
            <h3><?= $header ?? '' ?></h3>
            <form action="auth/authenticate" method="POST" class="py-3 col-8">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Ваш email"
                        value="<?= old("email") ?>">
                    <?= isset($validation) ? $validation->listErrors("email") : "" ?>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Пароль</label>
                    <input type="password" class="form-control <?= !empty($passwordError) ? 'is-invalid' : '' ?>" id="password" name="password" placeholder="Пароль">
                    <?= isset($validation) ? $validation->listErrors("password") : "" ?>
                    <? if (!empty($passwordError)): ?>
                        <div class="invalid-feedback d-block">
                            <?= htmlspecialchars($passwordError) ?>
                        </div>
                    <? endif; ?>
                </div>
                <button type="submit" class="btn btn-primary">Войти</button>
                <a href="auth/register" class="btn btn-link">Нет аккаунта? Зарегистрироваться</a>
            </form>
        </div>
    </div>
</main>
<?
require_once V_COMPONENTS . "/footer.tmpl.php";
?>