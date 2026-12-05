<?php

/**
 * Spoločné rozloženie aplikácie MovieTracker (hlavička, menu, päta).
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 */

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

// Názov aktuálneho kontroléra – slúži len na zvýraznenie položky v menu.
$current = isset($_GET['c']) && is_string($_GET['c']) && trim($_GET['c']) !== ''
    ? strtolower(trim($_GET['c']))
    : 'home';
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= App\Configuration::APP_NAME ?></title>
    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $link->asset('favicons/apple-touch-icon.png') ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $link->asset('favicons/favicon-32x32.png') ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $link->asset('favicons/favicon-16x16.png') ?>">
    <link rel="manifest" href="<?= $link->asset('favicons/site.webmanifest') ?>">
    <link rel="shortcut icon" href="<?= $link->asset('favicons/favicon.ico') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/movietracker.css') ?>">
    <script src="<?= $link->asset('js/movietracker.js') ?>" defer></script>
</head>
<body>

<header class="site-header">
    <div class="container">
        <a class="brand" href="<?= $link->url('home.index') ?>">
            <span class="logo" aria-hidden="true">MT</span>
            <span><?= App\Configuration::APP_NAME ?></span>
        </a>

        <input type="checkbox" id="burger" class="burger-toggle" aria-label="Zobraziť menu">
        <label for="burger" class="burger">☰ Menu</label>

        <div class="menu">
            <nav class="main-nav" aria-label="Hlavná navigácia">
                <ul>
                    <li><a href="<?= $link->url('home.index') ?>"<?= $current === 'home' ? ' aria-current="page"' : '' ?>>Katalóg</a></li>
                    <?php if ($user->isLoggedIn()) { ?>
                        <li><a href="<?= $link->url('watchlist.index') ?>"<?= $current === 'watchlist' ? ' aria-current="page"' : '' ?>>Môj zoznam</a></li>
                        <li><a href="<?= $link->url('collection.index') ?>"<?= $current === 'collection' ? ' aria-current="page"' : '' ?>>Kolekcie</a></li>
                        <?php if ($user->isAdmin()) { ?>
                            <li><a href="<?= $link->url('admin.index') ?>"<?= $current === 'admin' ? ' aria-current="page"' : '' ?>>Správa</a></li>
                        <?php } ?>
                    <?php } ?>
                </ul>
            </nav>
            <div class="auth">
                <?php if ($user->isLoggedIn()) { ?>
                    <span class="user-chip">👤 <?= e($user->getName()) ?><?= $user->isAdmin() ? ' (admin)' : '' ?></span>
                    <a class="btn" href="<?= $link->url('auth.logout') ?>">Odhlásiť</a>
                <?php } else { ?>
                    <a class="btn" href="<?= App\Configuration::LOGIN_URL ?>">Prihlásiť sa</a>
                    <a class="btn btn-primary" href="<?= $link->url('auth.register') ?>">Registrovať</a>
                <?php } ?>
            </div>
        </div>
    </div>
</header>

<main class="container">
    <?= $contentHTML ?>
</main>

<footer class="site-footer">
    <div class="container">
        <span>© <?= date('Y') ?> <?= App\Configuration::APP_NAME ?></span>
        <ul>
            <li><a href="#">O projekte</a></li>
            <li><a href="#">Kontakt</a></li>
            <li><a href="#">Podmienky použitia</a></li>
        </ul>
    </div>
</footer>

</body>
</html>
