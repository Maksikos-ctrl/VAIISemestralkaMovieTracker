<?php

/**
 * Pohľad: formulár na pridanie / úpravu kolekcie (CREATE + UPDATE).
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 */

/** @var \App\Models\Collection $collection */
/** @var string[] $errors */
/** @var bool $isEdit */
/** @var \Framework\Support\LinkGenerator $link */

$action = $isEdit ? $link->url('collection.edit', ['id' => $collection->id]) : $link->url('collection.create');
?>
<div class="page-head">
    <h1><?= $isEdit ? 'Upraviť kolekciu' : 'Pridať kolekciu' ?></h1>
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

<form class="card movie-form" method="post" action="<?= $action ?>">
    <label for="name">Názov</label>
    <input id="name" name="name" type="text" maxlength="100" required value="<?= e($collection->name) ?>">

    <label for="description">Popis</label>
    <input id="description" name="description" type="text" maxlength="255" value="<?= e($collection->description) ?>">

    <div class="form-actions">
        <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Uložiť zmeny' : 'Pridať' ?></button>
        <a class="btn" href="<?= $link->url('collection.index') ?>">Zrušiť</a>
    </div>
</form>
