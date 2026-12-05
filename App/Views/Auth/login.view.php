<?php

/**
 * Pohľad: prihlasovací formulár.
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 */

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="page-head">
    <h1>Prihlásenie</h1>
</div>

<?php if ($message) { ?>
    <div class="card form-errors" role="alert"><?= e($message) ?></div>
<?php } ?>

<form class="card movie-form" method="post" action="<?= $link->url('auth.login') ?>">
    <label for="username">Používateľské meno</label>
    <input id="username" name="username" type="text" maxlength="30" required autofocus>

    <label for="password">Heslo</label>
    <input id="password" name="password" type="password" required>

    <div class="form-actions">
        <button class="btn btn-primary" type="submit" name="submit">Prihlásiť sa</button>
        <a class="btn" href="<?= $link->url('auth.register') ?>">Vytvoriť účet</a>
    </div>
</form>
