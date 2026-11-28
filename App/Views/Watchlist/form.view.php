<?php

/**
 * Pohľad: formulár na pridanie / úpravu filmu (CREATE + UPDATE).
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 */

use App\Models\Movie;

/** @var Movie $movie */
/** @var string[] $errors */
/** @var bool $isEdit */
/** @var \App\Models\Collection[] $collections */
/** @var \Framework\Support\LinkGenerator $link */

$action = $isEdit ? $link->url('watchlist.edit', ['id' => $movie->id]) : $link->url('watchlist.create');
?>
<div class="page-head">
    <h1><?= $isEdit ? 'Upraviť film' : 'Pridať film' ?></h1>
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

<form class="card movie-form" data-movie-form method="post" action="<?= $action ?>">
    <label for="title">Názov</label>
    <input id="title" name="title" type="text" maxlength="150" required value="<?= e($movie->title) ?>">

    <label for="year">Rok</label>
    <input id="year" name="year" type="number" min="1888" max="2100" required value="<?= e($movie->year) ?>">

    <label for="genres">Žánre (oddelené čiarkou)</label>
    <input id="genres" name="genres" type="text" maxlength="100" value="<?= e($movie->genres) ?>">

    <label for="status">Stav</label>
    <select id="status" name="status">
        <?php foreach (Movie::STATUSES as $status) { ?>
            <option<?= $movie->status === $status ? ' selected' : '' ?>><?= e($status) ?></option>
        <?php } ?>
    </select>

    <label for="rating">Hodnotenie</label>
    <select id="rating" name="rating">
        <option value="">— bez hodnotenia —</option>
        <?php for ($i = 1; $i <= 5; $i++) { ?>
            <option value="<?= $i ?>"<?= $movie->rating === $i ? ' selected' : '' ?>><?= $i ?> / 5</option>
        <?php } ?>
    </select>
    <small id="rating-preview" class="hint"></small>

    <label for="collectionId">Kolekcia</label>
    <select id="collectionId" name="collectionId">
        <option value="">— žiadna —</option>
        <?php foreach ($collections as $collection) { ?>
            <option value="<?= (int)$collection->id ?>"<?= $movie->collectionId === $collection->id ? ' selected' : '' ?>><?= e($collection->name) ?></option>
        <?php } ?>
    </select>

    <label for="note">Poznámka</label>
    <input id="note" name="note" type="text" maxlength="255" value="<?= e($movie->note) ?>">
    <small id="note-counter" class="hint"></small>

    <div class="form-actions">
        <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Uložiť zmeny' : 'Pridať' ?></button>
        <a class="btn" href="<?= $link->url('watchlist.index') ?>">Zrušiť</a>
    </div>
</form>
