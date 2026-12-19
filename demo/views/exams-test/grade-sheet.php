<?php

/** @var yii\web\View $this */
/** @var array $rows */

use yii\helpers\Html;

$this->title = 'Grade sheet — camelCase action & multi-controller scope demo';
?>
<?= $this->render('//shared/_context', [
    'feature' => 'kebab-case action ID from camelCase method + shared multi-controller tab definition',
    'note' => 'This action method is <code>actionGradeSheet()</code>, so the route/action ID is '
        . '<code>grade-sheet</code>. The registry lists <code>grade-sheet</code> in the tab\'s '
        . '<code>actions</code> (Pass 1 match). The same <code>$gradeSheetTab</code> definition is injected '
        . 'into BOTH the <code>student</code> and <code>exams-test</code> bundles with '
        . '<code>controllers =&gt; [\'student\', \'exams-test\']</code>, so the tab also appears on Student '
        . 'pages but only activates where controller AND action match. Because the <code>exams-test</code> '
        . 'bundle omits <code>refActions</code>, auto-reflection also registers both <code>grade-sheet</code> '
        . 'and <code>gradeSheet</code> in the Pass 2 whitelist.',
]) ?>

<h1 class="h3 mb-3">Grade sheet</h1>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
            <tr>
                <th>Student</th>
                <th>Admission No</th>
                <th>Exam</th>
                <th class="text-end">Score</th>
                <th class="text-end">Out of</th>
                <th class="text-end">%</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <?php
                $max = (int)$row['max_score'];
                $pct = $max > 0 ? round(((int)$row['score'] / $max) * 100, 1) : 0.0;
                ?>
                <tr>
                    <td><?= Html::encode($row['student']) ?></td>
                    <td><code><?= Html::encode($row['admission_no']) ?></code></td>
                    <td><?= Html::encode($row['exam']) ?></td>
                    <td class="text-end"><?= (int)$row['score'] ?></td>
                    <td class="text-end"><?= $max ?></td>
                    <td class="text-end"><?= Html::encode((string)$pct) ?>%</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
