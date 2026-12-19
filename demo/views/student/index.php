<?php

/** @var yii\web\View $this */
/** @var array $students */
/** @var array $classes indexed by class id */

use yii\helpers\Html;

$this->title = 'Students — Static CRUD demo';
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Pass 1 — direct action match across a CRUD workflow',
    'note' => 'This page has controller <code>student</code> and action <code>index</code>. '
        . 'The registry item <code>roster</code> lists <code>actions = [index, view, create, update, delete]</code>, '
        . 'so the <strong>Student Roster</strong> tab is highlighted directly on every Student CRUD page '
        . 'without any string sniffing.',
]) ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Students</h1>
    <?= Html::a('+ New student', ['create'], ['class' => 'btn btn-primary']) ?>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
            <tr>
                <th>#</th>
                <th>Admission No</th>
                <th>Name</th>
                <th>Class</th>
                <th>Email</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($students)): ?>
                <tr>
                    <td colspan="7" class="text-center text-body-secondary py-4">
                        No students in the static data set. Create one or reset demo data.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($students as $student): ?>
                    <?php $class = $classes[(int)$student['class_id']] ?? null; ?>
                    <tr>
                        <td><?= (int)$student['id'] ?></td>
                        <td><code><?= Html::encode($student['admission_no']) ?></code></td>
                        <td><?= Html::encode($student['name']) ?></td>
                        <td><?= Html::encode($class['name'] ?? 'Unassigned') ?></td>
                        <td><?= Html::encode($student['email']) ?></td>
                        <td>
                            <span class="badge <?= $student['status'] === 'active' ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                <?= Html::encode($student['status']) ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <?= Html::a('View', ['view', 'id' => $student['id']], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                <?= Html::a('Edit', ['update', 'id' => $student['id']], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                                <?= Html::beginForm(['delete', 'id' => $student['id']], 'post', [
                                    'class' => 'd-inline',
                                    'onsubmit' => 'return confirm("Delete this student?");',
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

<p class="small text-body-secondary mt-3 mb-0">
    The <strong>New student</strong> / <strong>View</strong> / <strong>Edit</strong> / <strong>Delete</strong>
    routes all resolve to actions listed in the <code>roster</code> tab's <code>actions</code> array.
    Watch the active tab stay on <strong>Student Roster</strong> through the whole workflow.
    Data is stored in the session and seeded from <code>DemoDataStore</code>.
</p>
