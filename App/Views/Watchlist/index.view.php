<?php

/**
 * Pohľad: stránka „Môj zoznam“ (READ + odkazy na CREATE / UPDATE / DELETE).
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 */

use App\Models\Movie;

/** @var Movie[] $movies */
/** @var string|null $filter */
/** @var array $counts */
/** @var int $total */
/** @var string|float|null $average */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="page-head">
    <h1>Môj zoznam</h1>
    <a class="btn btn-primary" href="<?= $link->url('watchlist.create') ?>">+ Pridať film</a>
</div>

<section class="stats" aria-label="Štatistiky">
    <?php foreach ($counts as $status => $count) { ?>
        <div class="card stat"><span><?= e($status) ?></span><strong><?= $count ?></strong></div>
    <?php } ?>
    <div class="card stat"><span>Priemerné hodnotenie</span>
        <strong><?= $average === null ? '—' : number_format((float)$average, 1, ',') . ' / 5' ?></strong></div>
</section>

<section aria-label="Zoznam filmov">
    <div class="toolbar">
        <div class="tabs" role="group" aria-label="Filter podľa stavu">
            <a class="tab<?= $filter === null ? ' active' : '' ?>"
               href="<?= $link->url('watchlist.index') ?>">Všetky (<?= $total ?>)</a>
            <?php foreach (Movie::STATUSES as $status) { ?>
                <a class="tab<?= $filter === $status ? ' active' : '' ?>"
                   href="<?= $link->url('watchlist.index', ['status' => $status]) ?>"><?= e($status) ?>
                    (<?= $counts[$status] ?>)</a>
            <?php } ?>
        </div>
    </div>

    <?php if (!$movies) { ?>
        <div class="placeholder"><p>Zoznam je zatiaľ prázdny.</p></div>
    <?php } ?>

    <ul class="movie-list">
        <?php foreach ($movies as $movie) { ?>
            <?php $rating = $movie->rating ?? 0; ?>
            <li class="movie">
                <div class="poster" role="img" aria-label="Plagát filmu <?= e($movie->title) ?>"></div>
                <div class="info">
                    <h2><?= e($movie->title) ?> <span class="year">(<?= e($movie->year) ?>)</span></h2>
                    <ul class="chips">
                        <?php foreach ($movie->getGenreList() as $genre) { ?>
                            <li class="chip"><?= e($genre) ?></li>
                        <?php } ?>
                    </ul>
                    <?php $collection = $movie->getCollection(); ?>
                    <?php if ($collection) { ?>
                        <small class="in-collection">📁 <?= e($collection->name) ?></small>
                    <?php } ?>
                </div>
                <div class="status"><?= e($movie->status) ?></div>
                <div class="rating">
                    <span class="stars" role="img"
                          aria-label="<?= $movie->rating === null ? 'Nehodnotené' : $rating . ' z 5' ?>"><?= str_repeat('★', $rating) ?><span class="off"><?= str_repeat('★', 5 - $rating) ?></span></span>
                    <small><?= $movie->rating === null ? '—' : $rating . '/5' ?></small>
                </div>
                <div class="note-field"><?= e($movie->note) ?></div>
                <div class="actions">
                    <a class="btn btn-small" href="<?= $link->url('watchlist.edit', ['id' => $movie->id]) ?>">Upraviť</a>
                    <form method="post" action="<?= $link->url('watchlist.delete') ?>"
                          onsubmit="return confirm('Naozaj odstrániť tento film?');">
                        <input type="hidden" name="id" value="<?= (int)$movie->id ?>">
                        <button class="btn btn-small btn-danger" type="submit">✕ Odstrániť</button>
                    </form>
                </div>
            </li>
        <?php } ?>
    </ul>
</section>
