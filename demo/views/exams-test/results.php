<?php

/** @var yii\web\View $this */
/** @var array $rows */

use yii\helpers\Html;

$this->title = 'Results — auto-reflection ref fallback demo';
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Pass 2 — `ref` fallback with AUTO-DISCOVERED refActions',
    'note' => 'No tab lists <code>results</code> in its <code>actions</code>, so Pass 1 finds no match. '
        . 'The <code>exams-test</code> registry bundle deliberately omits <code>refActions</code>; the widget '
        . 'reflects the controller and automatically harvests public methods, converting '
        . '<code>actionResults()</code> to <code>results</code> (and <code>actionGradeSheet()</code> to both '
        . '<code>grade-sheet</code> and <code>gradeSheet</code>). Because <code>results</code> is in the '
        . 'auto-harvested whitelist and this URL contains <code>?ref=results</code>, the Results tab activates '
        . 'through Pass 2.',
]) ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Exam results</h1>
    <?= Html::a('Open again with explicit ref token', ['results', 'ref' => 'results'], ['class' => 'btn btn-outline-success']) ?>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
            <tr>
                <th>Exam</th>
                <th>Subject</th>
                <th>Class</th>
                <th class="text-end">Entries</th>
                <th class="text-end">Average</th>
                <th class="text-end">Highest</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= Html::encode($row['exam']) ?></td>
                    <td><?= Html::encode($row['subject']) ?></td>
                    <td><?= Html::encode($row['class']) ?></td>
                    <td class="text-end"><?= (int)$row['entries'] ?></td>
                    <td class="text-end"><?= Html::encode((string)$row['average']) ?></td>
                    <td class="text-end"><?= (int)$row['highest'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="alert alert-info mt-3 mb-0 small">
    If you open <code>/exams-test/results</code> <strong>without</strong> <code>?ref=results</code>
    (type the URL manually and remove the query), Pass 2 will not match and no tab will be highlighted.
    That proves the fallback relies on the <code>ref</code> token, while Pass 1 direct action matching
    does not depend on query strings.
</div>
