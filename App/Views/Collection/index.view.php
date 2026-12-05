<?php

/**
 * Pohľad: zoznam kolekcií (READ) s filmami, ktoré do nich patria (vzťah 1:N).
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 */

/** @var \App\Models\Collection[] $collections */
/** @var int $userId */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>
<div class="page-head">
    <h1>Kolekcie</h1>
    <?php if ($user->isAdmin()) { ?>
        <a class="btn btn-primary" href="<?= $link->url('collection.create') ?>">+ Pridať kolekciu</a>
    <?php } ?>
</div>

<?php if (!$collections) { ?>
    <div class="placeholder"><p>Zatiaľ nemáš žiadnu kolekciu.</p></div>
<?php } ?>

<div class="card-grid">
    <?php foreach ($collections as $collection) { ?>
        <?php $movies = $collection->getMovies($userId); ?>
        <article class="card">
            <h2><?= e($collection->name) ?> <span class="year">(<?= count($movies) ?>)</span></h2>
            <p><?= e($collection->description) ?></p>
            <?php if ($movies) { ?>
                <ul class="chips">
                    <?php foreach ($movies as $movie) { ?>
                        <li class="chip"><?= e($movie->title) ?></li>
                    <?php } ?>
                </ul>
            <?php } else { ?>
                <p><small>Kolekcia je prázdna. Film do nej pridáš vo formulári filmu.</small></p>
            <?php } ?>
            <?php if ($user->isAdmin()) { ?>
            <div class="actions">
                <a class="btn btn-small" href="<?= $link->url('collection.edit', ['id' => $collection->id]) ?>">Upraviť</a>
                <form method="post" action="<?= $link->url('collection.delete') ?>"
                      data-confirm="Odstrániť kolekciu? Filmy v nej ostanú v zozname.">
                    <input type="hidden" name="id" value="<?= (int)$collection->id ?>">
                    <button class="btn btn-small btn-danger" type="submit">✕ Odstrániť</button>
                </form>
            </div>
            <?php } ?>
        </article>
    <?php } ?>
</div>
