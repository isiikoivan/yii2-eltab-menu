<?php

/** @var yii\web\View $this */
/** @var array $student */

use yii\helpers\Html;

$this->title = 'Student — ' . $student['name'];
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Pass 1 — direct action match ("view")',
    'note' => 'The current action is <code>view</code>, which is listed in the <strong>Student Roster</strong> '
        . 'tab\'s <code>actions</code>, so that tab stays active on the detail page too.',
]) ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0"><?= Html::encode($student['name']) ?></h1>
    <div class="d-flex gap-2">
        <?= Html::a('Edit', ['update', 'id' => $student['id']], ['class' => 'btn btn-secondary']) ?>
        <?= Html::a('Back to roster', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9"><?= (int)$student['id'] ?></dd>

            <dt class="col-sm-3">Admission number</dt>
            <dd class="col-sm-9"><code><?= Html::encode($student['admission_no']) ?></code></dd>

            <dt class="col-sm-3">Class</dt>
            <dd class="col-sm-9"><?= Html::encode($class['name'] ?? 'Unassigned') ?></dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9"><?= Html::encode($student['email']) ?></dd>

            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9"><?= Html::encode($student['status']) ?></dd>
        </dl>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h6">Jump to related Student tabs</h2>
        <div class="d-flex flex-wrap gap-2">
            <?= Html::a('Attendance', ['attendance'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
            <?= Html::a('Fees & balances', ['fees'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
            <?= Html::a(
                'Report cards (opens with ?ref=report-cards)',
                ['report-card', 'ref' => 'report-cards'],
                ['class' => 'btn btn-sm btn-outline-success'],
            ) ?>
        </div>
        <p class="small text-body-secondary mt-2 mb-0">
            The report-card link includes the <code>ref=report-cards</code> query token so Pass 2 can
            highlight the Report Cards tab even though that action is not in any tab's <code>actions</code>.
        </p>
    </div>
</div>
