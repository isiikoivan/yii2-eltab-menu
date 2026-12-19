<?php

/** @var yii\web\View $this */
/** @var array $exams */
/** @var array $classes indexed by class id */

use yii\helpers\Html;

$this->title = 'Exams & tests — Static CRUD demo';
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Auto reflection (no `refActions` key) + Pass 1 CRUD action match',
    'note' => 'The <code>exams-test</code> bundle in the registry does NOT declare a top-level '
        . '<code>refActions</code> array. For Pass 2 fallback the widget reflects this controller and harvests '
        . 'all public <code>actionXxx()</code> methods. Direct matches still use each tab\'s <code>actions</code> '
        . 'array; here <code>index</code> activates <strong>All Exams</strong>.',
]) ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Exams &amp; tests</h1>
    <div class="d-flex gap-2">
        <?= Html::a('Grade sheet (camelCase action demo)', ['grade-sheet'], ['class' => 'btn btn-outline-primary']) ?>
        <?= Html::a('Results (?ref=results)', ['results', 'ref' => 'results'], ['class' => 'btn btn-outline-success']) ?>
        <?= Html::a('+ New exam', ['create'], ['class' => 'btn btn-primary']) ?>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Subject</th>
                <th>Class</th>
                <th>Date</th>
                <th class="text-end">Max score</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($exams)): ?>
                <tr>
                    <td colspan="7" class="text-center text-body-secondary py-4">No exams yet.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($exams as $exam): ?>
                    <?php $class = $classes[(int)$exam['class_id']] ?? null; ?>
                    <tr>
                        <td><?= (int)$exam['id'] ?></td>
                        <td><?= Html::encode($exam['title']) ?></td>
                        <td><?= Html::encode($exam['subject']) ?></td>
                        <td><?= Html::encode($class['name'] ?? 'Unassigned') ?></td>
                        <td><?= Html::encode($exam['exam_date']) ?></td>
                        <td class="text-end"><?= (int)$exam['max_score'] ?></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <?= Html::a('View', ['view', 'id' => $exam['id']], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                <?= Html::a('Edit', ['update', 'id' => $exam['id']], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                                <?= Html::beginForm(['delete', 'id' => $exam['id']], 'post', [
                                    'class' => 'd-inline',
                                    'onsubmit' => 'return confirm("Delete this exam?");',
                                ]) ?>
                                    <?= Html::submitButton('Delete', ['class' => 'btn btn-sm btn-outline-danger']) ?>
                                <?= Html::endForm() ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
