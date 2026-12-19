<?php

/** @var yii\web\View $this */
/** @var array $exam */
/** @var string[] $errors */
/** @var array $classes */

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
?>
<?php if ($errors !== []): ?>
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1">Please fix the following:</div>
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= Html::encode($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?= Html::beginForm('', 'post', ['class' => 'card shadow-sm']) ?>
<div class="card-body">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="exam-title">Title <span class="text-danger">*</span></label>
            <?= Html::textInput('exam[title]', $exam['title'], ['id' => 'exam-title', 'class' => 'form-control', 'required' => true]) ?>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="exam-subject">Subject <span class="text-danger">*</span></label>
            <?= Html::textInput('exam[subject]', $exam['subject'], ['id' => 'exam-subject', 'class' => 'form-control', 'required' => true]) ?>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="exam-class-id">Class <span class="text-danger">*</span></label>
            <?= Html::dropDownList(
                'exam[class_id]',
                (int)$exam['class_id'],
                ArrayHelper::map($classes, 'id', 'name'),
                ['id' => 'exam-class-id', 'class' => 'form-select', 'prompt' => 'Choose a class'],
            ) ?>
        </div>

        <div class="col-md-3">
            <label class="form-label" for="exam-date">Exam date <span class="text-danger">*</span></label>
            <?= Html::input('date', 'exam[exam_date]', $exam['exam_date'], ['id' => 'exam-date', 'class' => 'form-control', 'required' => true]) ?>
        </div>

        <div class="col-md-3">
            <label class="form-label" for="exam-max-score">Max score <span class="text-danger">*</span></label>
            <?= Html::input('number', 'exam[max_score]', $exam['max_score'], ['id' => 'exam-max-score', 'class' => 'form-control', 'min' => 1, 'required' => true]) ?>
        </div>
    </div>
</div>
<div class="card-footer bg-transparent d-flex gap-2">
    <?= Html::submitButton('Save exam', ['class' => 'btn btn-primary']) ?>
    <?= Html::a('Cancel', $cancelUrl ?? ['index'], ['class' => 'btn btn-outline-secondary']) ?>
</div>
<?= Html::endForm() ?>
