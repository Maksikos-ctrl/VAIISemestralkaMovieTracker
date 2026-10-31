<?php

/**
 * Pohľad: stránka „Môj zoznam“.
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 */

/** @var array $movies Zoznam filmov používateľa */
/** @var array $statuses Možné stavy záznamu */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="page-head">
    <h1>Môj zoznam</h1>
    <a class="btn btn-primary" href="<?= $link->url('home.index') ?>">+ Pridať film z katalógu</a>
</div>

<section class="stats" aria-label="Štatistiky">
    <div class="card stat"><span>Videl som</span><strong>24</strong></div>
    <div class="card stat"><span>Pozerám</span><strong>2</strong></div>
    <div class="card stat"><span>Chcem vidieť</span><strong>11</strong></div>
    <div class="card stat"><span>Priemerné hodnotenie</span><strong>4,1 / 5</strong></div>
</section>

<section aria-label="Zoznam filmov">
    <div class="toolbar">
        <div class="tabs" role="group" aria-label="Filter podľa stavu">
            <button class="tab active" type="button">Všetky (37)</button>
            <button class="tab" type="button">Chcem vidieť (11)</button>
            <button class="tab" type="button">Pozerám (2)</button>
            <button class="tab" type="button">Videl som (24)</button>
        </div>
        <div class="filters">
            <label class="sr-only" for="search">Hľadať v zozname</label>
            <input id="search" type="search" placeholder="🔍 Hľadať v zozname…">
            <label class="sr-only" for="sort">Zoradiť podľa</label>
            <select id="sort">
                <option>Zoradiť: Dátum pridania</option>
                <option>Zoradiť: Názov</option>
                <option>Zoradiť: Hodnotenie</option>
            </select>
        </div>
    </div>

    <ul class="movie-list">
        <?php foreach ($movies as $i => $movie) { ?>
            <?php $rating = $movie['rating'] ?? 0; ?>
            <li class="movie">
                <div class="poster" role="img" aria-label="Plagát filmu <?= e($movie['title']) ?>"></div>
                <div class="info">
                    <h2><?= e($movie['title']) ?> <span class="year">(<?= e($movie['year']) ?>)</span></h2>
                    <ul class="chips">
                        <?php foreach ($movie['genres'] as $genre) { ?>
                            <li class="chip"><?= e($genre) ?></li>
                        <?php } ?>
                    </ul>
                </div>
                <div class="status">
                    <label class="sr-only" for="status-<?= $i ?>">Stav</label>
                    <select id="status-<?= $i ?>">
                        <?php foreach ($statuses as $status) { ?>
                            <option<?= $status === $movie['status'] ? ' selected' : '' ?>><?= e($status) ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="rating">
                    <span class="stars" role="img"
                          aria-label="<?= $movie['rating'] === null ? 'Nehodnotené' : $rating . ' z 5' ?>"><?= str_repeat('★', $rating) ?><span class="off"><?= str_repeat('★', 5 - $rating) ?></span></span>
                    <small><?= $movie['rating'] === null ? '—' : $rating . '/5' ?></small>
                </div>
                <div class="note-field">
                    <label class="sr-only" for="note-<?= $i ?>">Poznámka</label>
                    <input id="note-<?= $i ?>" type="text" value="<?= e($movie['note']) ?>"
                           placeholder="Pridať poznámku…">
                </div>
                <div class="actions">
                    <a class="btn btn-small" href="#">Detail</a>
                    <button class="btn btn-small btn-danger" type="button">✕ Odstrániť</button>
                </div>
            </li>
        <?php } ?>
    </ul>

    <nav class="pagination" aria-label="Stránkovanie">
        <span>Zobrazené 1–<?= count($movies) ?> z 37</span>
        <ul>
            <li><a href="#" aria-label="Predchádzajúca">‹</a></li>
            <li><a href="#" aria-current="page">1</a></li>
            <li><a href="#">2</a></li>
            <li><a href="#">3</a></li>
            <li><a href="#">…</a></li>
            <li><a href="#">13</a></li>
            <li><a href="#" aria-label="Nasledujúca">›</a></li>
        </ul>
    </nav>
</section>
