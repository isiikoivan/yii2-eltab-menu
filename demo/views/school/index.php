<?php

/** @var yii\web\View $this */
/** @var array $classes */
/** @var array $students */
/** @var array $exams */

use yii\helpers\Html;

$this->title = 'School overview — Eltabs Menu demo';
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Pass 1 — default `controllerId` fallback (no `controllers` key)',
    'note' => 'Every tab in the <code>school</code> bundle omits <code>controllers</code>. The widget then compares '
        . 'the current controller with its <code>controllerId</code> property. The layout passes '
        . '<code>controllerId =&gt; \$currentControllerId</code>, and even if omitted, <code>init()</code> falls back '
        . 'to <code>Yii::\$app-&gt;controller-&gt;id</code>. Action <code>index</code> matches '
        . '<code>School Info</code> directly.',
]) ?>

<h1 class="h3 mb-1">Green Valley High School <span class="text-body-secondary fs-6">(static demo)</span></h1>
<p class="text-body-secondary">Static demo school records managed with session-backed CRUD.</p>

<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="text-body-secondary small text-uppercase">Classes</div>
                <div class="display-6"><?= count($classes) ?></div>
                <?= Html::a('Manage classes →', ['classes'], ['class' => 'small text-decoration-none']) ?>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="text-body-secondary small text-uppercase">Students</div>
                <div class="display-6"><?= count($students) ?></div>
                <?= Html::a('Open student roster →', ['/student/index'], ['class' => 'small text-decoration-none']) ?>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="text-body-secondary small text-uppercase">Exams</div>
                <div class="display-6"><?= count($exams) ?></div>
                <?= Html::a('Open exams & tests →', ['/exams-test/index'], ['class' => 'small text-decoration-none']) ?>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h6">Quick navigation</h2>
        <div class="d-flex flex-wrap gap-2">
            <?= Html::a('Classes & rooms', ['classes'], ['class' => 'btn btn-sm btn-primary']) ?>
            <?= Html::a('Terms & calendar', ['terms'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
            <?= Html::a('Student roster (different bundle)', ['/student/index'], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
            <?= Html::a('Grade sheet (shared tab scope)', ['/exams-test/grade-sheet'], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
        </div>
    </div>
</div>
