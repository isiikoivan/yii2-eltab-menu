<?php

/** @var yii\web\View $this */
/** @var array $class */
/** @var string[] $errors */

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
            <label class="form-label" for="class-name">Class name <span class="text-danger">*</span></label>
            <?= Html::textInput('class[name]', $class['name'], ['id' => 'class-name', 'class' => 'form-control', 'required' => true]) ?>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="class-teacher">Teacher <span class="text-danger">*</span></label>
            <?= Html::textInput('class[teacher]', $class['teacher'], ['id' => 'class-teacher', 'class' => 'form-control', 'required' => true]) ?>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="class-room">Room <span class="text-danger">*</span></label>
            <?= Html::textInput('class[room]', $class['room'], ['id' => 'class-room', 'class' => 'form-control', 'required' => true]) ?>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="class-capacity">Capacity <span class="text-danger">*</span></label>
            <?= Html::input('number', 'class[capacity]', $class['capacity'], ['id' => 'class-capacity', 'class' => 'form-control', 'min' => 1, 'required' => true]) ?>
        </div>
    </div>
</div>
<div class="card-footer bg-transparent d-flex gap-2">
    <?= Html::submitButton('Save class', ['class' => 'btn btn-primary']) ?>
    <?= Html::a('Cancel', ['classes'], ['class' => 'btn btn-outline-secondary']) ?>
</div>
<?= Html::endForm() ?>
