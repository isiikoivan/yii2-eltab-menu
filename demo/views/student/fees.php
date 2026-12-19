<?php

/** @var yii\web\View $this */
/** @var array $students */
/** @var bool $isAdmin */

use yii\helpers\Html;

$this->title = 'Fees — visibility pruning demo';
?>
<?= $this->render('//shared/_context', [
    'feature' => '`visible` boolean pruning + Pass 1 direct match ("fees")',
    'note' => 'The <strong>Fees &amp; Balances</strong> tab has '
        . '<code>\'visible\' =&gt; (bool) Yii::$app-&gt;session-&gt;get(\'demo_is_admin\', true)</code>. '
        . 'The widget only prunes a tab on strict <code>false</code>. Use <strong>Switch to Guest mode</strong> '
        . 'in the sidebar: the Fees tab disappears from the Student menu, yet this page still loads when visited '
        . 'directly because visibility controls menu rendering, not access control. Add a controller filter '
        . 'for real authorization.',
]) ?>

<div class="alert alert-<?= $isAdmin ? 'success' : 'warning' ?>">
    Admin mode is currently <strong><?= $isAdmin ? 'ON' : 'OFF' ?></strong>.
    <?php if ($isAdmin): ?>
        The Fees tab is rendered because <code>visible === true</code>.
    <?php else: ?>
        The Fees tab was pruned from the menu because <code>visible === false</code> — you should not see it above.
        Toggle admin mode back on in the sidebar to bring it back.
    <?php endif; ?>
</div>

<h1 class="h3 mb-3">Fees &amp; balances</h1>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
            <tr>
                <th>Student</th>
                <th class="text-end">Paid</th>
                <th class="text-end">Total</th>
                <th class="text-end">Balance</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($students as $student): ?>
                <?php $balance = (int)$student['fees_total'] - (int)$student['fees_paid']; ?>
                <tr>
                    <td><?= Html::encode($student['name']) ?></td>
                    <td class="text-end"><?= number_format((int)$student['fees_paid']) ?></td>
                    <td class="text-end"><?= number_format((int)$student['fees_total']) ?></td>
                    <td class="text-end">
                        <span class="badge <?= $balance <= 0 ? 'text-bg-success' : 'text-bg-danger' ?>">
                            <?= number_format($balance) ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
