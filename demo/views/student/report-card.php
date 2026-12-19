<?php

/** @var yii\web\View $this */
/** @var array $rows */

use yii\helpers\Html;

$this->title = 'Report cards — Pass 2 ref fallback demo';
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Pass 2 — `ref` fallback matched against the CURRENT URL',
    'note' => 'No tab lists <code>report-card</code> in its <code>actions</code>, so Pass 1 finds no direct match. '
        . 'Pass 2 then runs because the current action <code>report-card</code> is listed in the student bundle\'s '
        . '<code>refActions</code>. The <strong>Report Cards</strong> tab has <code>\'ref\' =&gt; \'ref=report-cards\'</code> '
        . 'and this URL contains <code>?ref=report-cards</code>, so the substring scan activates the tab. '
        . 'Refresh this page (F5): the URL still carries the token, so the tab stays highlighted.',
]) ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Report cards</h1>
    <?= Html::a(
        'Continue to Archive (referrer demo) →',
        ['archive'],
        ['class' => 'btn btn-success'],
    ) ?>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
            <tr>
                <th>Student</th>
                <th>Admission No</th>
                <th>Subject</th>
                <th class="text-end">Score</th>
                <th>Grade</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= Html::encode($row['student']) ?></td>
                    <td><code><?= Html::encode($row['admission_no']) ?></code></td>
                    <td><?= Html::encode($row['subject']) ?></td>
                    <td class="text-end"><?= (int)$row['score'] ?></td>
                    <td><span class="badge text-bg-primary"><?= Html::encode($row['grade']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="alert alert-info mt-3 mb-0 small">
    <strong>Next demo:</strong> click <em>Continue to Archive</em> above. The Archive URL is
    <code>/student/archive</code> with <strong>no</strong> <code>ref</code> query parameter. The HTTP Referer
    will still be this page's URL, which contains <code>ref=report-cards</code>, so Pass 2 should keep the
    Report Cards tab active via referrer matching.
</div>
