<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

$controllerId = Yii::$app->controller->id;
$actionId = Yii::$app->controller->action->id;
$isAdmin = (bool)Yii::$app->session->get('demo_is_admin', true);

$navItems = [
    ['label' => 'Demo Home', 'url' => ['/site/index'], 'controllers' => ['site']],
    ['label' => 'School', 'url' => ['/school/index'], 'controllers' => ['school']],
    ['label' => 'Students', 'url' => ['/student/index'], 'controllers' => ['student']],
    ['label' => 'Exams & Tests', 'url' => ['/exams-test/index'], 'controllers' => ['exams-test']],
];
?>
<aside class="demo-sidebar">
    <div class="row justify-content-center">
        <div class="">
            <a class="demo-brand" href="<?= Html::encode(Yii::$app->homeUrl) ?>" title="Eltabs Menu Demo home">
                <?= Html::img('@web/images/EltabsNavigationTabBanner-small.png', [
                    'alt' => 'Eltabs Navigation Tab demo',
                    'class' => 'demo-brand-img',
                ]) ?>
            </a>
        </div>
    </div>
    <p class="demo-sidebar-heading">Demo modules</p>
    <ul class="nav flex-column demo-nav">
        <?php foreach ($navItems as $item): ?>
            <?php $isActive = in_array($controllerId, $item['controllers'], true); ?>
            <li class="nav-item p-1">
                <?= Html::a($item['label'], $item['url'], [
                    'class' => 'nav-link demo-side-link' . ($isActive ? ' active' : ''),
                ]) ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <p class="demo-sidebar-heading mt-3">Widget demos</p>
    <ul class="demo-sidebar-links">
        <li class="p-1"><?= Html::a('Direct action match (CRUD)', ['/student/index']) ?></li>
        <li class="p-1"><?= Html::a('Pass 2 — current URL ref', ['/student/report-card', 'ref' => 'report-cards']) ?></li>
        <li class="p-1"><?= Html::a('Pass 2 — auto reflection', ['/exams-test/results', 'ref' => 'results']) ?></li>
        <li class="p-1"><?= Html::a('kebab-case action ID', ['/exams-test/grade-sheet']) ?></li>
        <li class="p-1"><?= Html::a('Multi-controller tab scope', ['/exams-test/grade-sheet']) ?></li>
    </ul>

    <div class="demo-role-card">
        <div class="demo-role-title">Demo role</div>
        <div class="mb-2">
            <?php if ($isAdmin): ?>
                <span class="badge text-bg-success">Admin mode ON</span>
            <?php else: ?>
                <span class="badge text-bg-warning">Guest mode (admin OFF)</span>
            <?php endif; ?>
        </div>
        <p class="demo-role-help">
            Toggles the computed <code>visible</code> flag of the
            <strong>Fees &amp; Balances</strong> tab on Student pages.
        </p>
        <?= Html::a(
            $isAdmin ? 'Switch to Guest mode' : 'Switch to Admin mode',
            ['/site/toggle-admin'],
            ['class' => 'btn btn-sm btn-outline-primary w-100 mb-2'],
        ) ?>
        <?= Html::a(
            'Reset static CRUD data',
            ['/site/reset-demo'],
            ['class' => 'btn btn-sm btn-outline-light w-100'],
        ) ?>
    </div>
</aside>
