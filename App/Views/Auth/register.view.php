<?php

/**
 * Pohľad: registračný formulár.
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 */

/** @var string[] $errors */
/** @var string $username */
/** @var string $name */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="page-head">
    <h1>Registrácia</h1>
</div>

<?php if ($errors) { ?>
    <div class="card form-errors" role="alert">
        <ul>
            <?php foreach ($errors as $error) { ?>
                <li><?= e($error) ?></li>
            <?php } ?>
        </ul>
    </div>
<?php } ?>

<form class="card movie-form" method="post" action="<?= $link->url('auth.register') ?>">
    <label for="username">Používateľské meno</label>
    <input id="username" name="username" type="text" minlength="3" maxlength="30" required
           pattern="[A-Za-z0-9_]+" value="<?= e($username) ?>">

    <label for="name">Zobrazované meno</label>
    <input id="name" name="name" type="text" maxlength="60" required value="<?= e($name) ?>">

    <label for="password">Heslo (aspoň 6 znakov)</label>
    <input id="password" name="password" type="password" minlength="6" required>

    <label for="password2">Heslo znova</label>
    <input id="password2" name="password2" type="password" minlength="6" required>

    <div class="form-actions">
        <button class="btn btn-primary" type="submit">Zaregistrovať sa</button>
        <a class="btn" href="<?= $link->url('auth.login') ?>">Už mám účet</a>
    </div>
</form>
