<?php

/** @var yii\web\View $this */
/** @var array $student */
/** @var string[] $errors */
/** @var array $classes */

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
            <label class="form-label" for="student-name">Name <span class="text-danger">*</span></label>
            <?= Html::textInput('student[name]', $student['name'], ['id' => 'student-name', 'class' => 'form-control', 'required' => true]) ?>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="student-admission-no">Admission number <span class="text-danger">*</span></label>
            <?= Html::textInput('student[admission_no]', $student['admission_no'], ['id' => 'student-admission-no', 'class' => 'form-control', 'required' => true]) ?>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="student-class-id">Class <span class="text-danger">*</span></label>
            <?= Html::dropDownList(
                'student[class_id]',
                (int)$student['class_id'],
                \yii\helpers\ArrayHelper::map($classes, 'id', 'name'),
                ['id' => 'student-class-id', 'class' => 'form-select', 'prompt' => 'Choose a class'],
            ) ?>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="student-email">Email</label>
            <?= Html::input('email', 'student[email]', $student['email'], ['id' => 'student-email', 'class' => 'form-control']) ?>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="student-status">Status</label>
            <?= Html::dropDownList(
                'student[status]',
                $student['status'],
                ['active' => 'active', 'suspended' => 'suspended'],
                ['id' => 'student-status', 'class' => 'form-select'],
            ) ?>
        </div>
    </div>
</div>
<div class="card-footer bg-transparent d-flex gap-2">
    <?= Html::submitButton('Save student', ['class' => 'btn btn-primary']) ?>
    <?= Html::a('Cancel', $cancelUrl ?? ['index'], ['class' => 'btn btn-outline-secondary']) ?>
</div>
<?= Html::endForm() ?>
