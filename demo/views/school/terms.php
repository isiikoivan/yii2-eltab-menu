<?php

/** @var yii\web\View $this */
/** @var array $terms */

use yii\helpers\Html;

$this->title = 'Terms & calendar — School tabs demo';
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Pass 1 — simple direct action match ("terms")',
    'note' => 'A one-action tab: <code>actions =&gt; [\'terms\']</code>. The current action '
        . '<code>terms</code> activates <strong>Terms &amp; Calendar</strong> and deactivates the other '
        . 'School tabs.',
]) ?>

<h1 class="h3 mb-3">Terms &amp; calendar</h1>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
            <tr>
                <th>Term</th>
                <th>Starts</th>
                <th>Ends</th>
                <th>Notes</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($terms as $term): ?>
                <tr>
                    <td class="fw-semibold"><?= Html::encode($term['name']) ?></td>
                    <td><?= Html::encode($term['starts']) ?></td>
                    <td><?= Html::encode($term['ends']) ?></td>
                    <td><?= Html::encode($term['note']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
