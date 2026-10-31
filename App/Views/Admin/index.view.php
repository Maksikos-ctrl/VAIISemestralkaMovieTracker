<?php

/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="page-head">
    <h1>Správa</h1>
</div>
<div class="card">
    Vitaj, <strong><?= e($user->getName()) ?></strong>!<br><br>
    Táto časť aplikácie je dostupná iba po prihlásení.
</div>
