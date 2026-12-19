<?php

/** @var yii\web\View $this */
/** @var array $exam */

use yii\helpers\Html;

$this->title = 'Exam — ' . $exam['title'];
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Pass 1 — direct action match ("view")',
    'note' => 'The <strong>All Exams</strong> tab lists <code>view</code> in its <code>actions</code>, '
        . 'so the tab stays active on the exam detail page.',
]) ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0"><?= Html::encode($exam['title']) ?></h1>
    <div class="d-flex gap-2">
        <?= Html::a('Edit', ['update', 'id' => $exam['id']], ['class' => 'btn btn-secondary']) ?>
        <?= Html::a('Back to exams', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9"><?= (int)$exam['id'] ?></dd>

            <dt class="col-sm-3">Title</dt>
            <dd class="col-sm-9"><?= Html::encode($exam['title']) ?></dd>

            <dt class="col-sm-3">Subject</dt>
            <dd class="col-sm-9"><?= Html::encode($exam['subject']) ?></dd>

            <dt class="col-sm-3">Class</dt>
            <dd class="col-sm-9"><?= Html::encode($class['name'] ?? 'Unassigned') ?></dd>

            <dt class="col-sm-3">Exam date</dt>
            <dd class="col-sm-9"><?= Html::encode($exam['exam_date']) ?></dd>

            <dt class="col-sm-3">Max score</dt>
            <dd class="col-sm-9"><?= (int)$exam['max_score'] ?></dd>
        </dl>
    </div>
</div>
