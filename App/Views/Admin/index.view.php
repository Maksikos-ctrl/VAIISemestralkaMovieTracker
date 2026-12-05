<?php

/**
 * Pohľad: správa aplikácie (iba rola admin) – zoznam používateľov.
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 */

/** @var \App\Models\User[] $users */
?>
<div class="page-head">
    <h1>Správa</h1>
</div>
<div class="card">
    <h2>Používatelia</h2>
    <table class="user-table">
        <thead>
        <tr><th>ID</th><th>Meno</th><th>Používateľské meno</th><th>Rola</th></tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u) { ?>
            <tr>
                <td><?= (int)$u->id ?></td>
                <td><?= e($u->name) ?></td>
                <td><?= e($u->username) ?></td>
                <td><?= e($u->role) ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
