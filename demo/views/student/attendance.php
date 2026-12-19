<?php

/** @var yii\web\View $this */
/** @var array $students */
/** @var array $classes indexed by class id */

use yii\helpers\Html;

$this->title = 'Attendance — Student tabs demo';
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Pass 1 — its own tab via direct action match ("attendance")',
    'note' => 'The <strong>Attendance</strong> tab lists <code>actions = [attendance]</code>, so it activates '
        . 'on this page while the <strong>Student Roster</strong> tab becomes inactive. Strict single-tab highlight '
        . 'is preserved because only one tab matches the current action.',
]) ?>

<h1 class="h3 mb-3">Attendance log</h1>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
            <tr>
                <th>Student</th>
                <th>Class</th>
                <th class="text-end">Present</th>
                <th class="text-end">Total</th>
                <th class="text-end">Rate</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($students as $student): ?>
                <?php
                $present = (int)$student['attendance_present'];
                $total = (int)$student['attendance_total'];
                $rate = $total > 0 ? round(($present / $total) * 100, 1) : 0.0;
                $class = $classes[(int)$student['class_id']] ?? null;
                ?>
                <tr>
                    <td><?= Html::encode($student['name']) ?></td>
                    <td><?= Html::encode($class['name'] ?? 'Unassigned') ?></td>
                    <td class="text-end"><?= $present ?></td>
                    <td class="text-end"><?= $total ?></td>
                    <td class="text-end">
                        <span class="badge <?= $rate >= 80 ? 'text-bg-success' : 'text-bg-warning' ?>">
                            <?= Html::encode((string)$rate) ?>%
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<p class="small text-body-secondary mt-3 mb-0">
    Look at the debug box above: current action ID is <code>attendance</code>, matching the registry item
    <code>attendance</code> via its <code>actions</code> array (Pass 1).
</p>
