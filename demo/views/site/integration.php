<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Integration Guide — Eltabs Menu demo';

$widgetSnippet = <<<'PHP'
// views/layouts/main.php
use app\components\EltabsMenuRegistry;
use Isiikoivan\Yii2EltabMenu\EltabMenuWidget;

$tabs = EltabsMenuRegistry::getTabs(Yii::$app->controller->id);

echo EltabMenuWidget::widget([
    'controllerId' => Yii::$app->controller->id, // optional fallback scope
    'items'        => $tabs,
]);
PHP;

$registrySnippet = <<<'PHP'
// components/EltabsMenuRegistry.php (excerpt)
'student' => [
    // Explicit Pass 2 whitelist (omit this key to auto-reflect actions)
    'refActions' => ['index', 'view', 'create', 'update', 'delete',
                     'attendance', 'fees', 'report-card', 'archive'],

    'roster' => [
        'label'       => 'Student Roster',
        'url'         => ['/student/index'],
        'controllers' => ['student'],               // optional (defaults to controllerId)
        'actions'     => ['index', 'view', 'create', 'update', 'delete'],
        'ref'         => 'ref=students',            // Pass 2 fallback token
        'visible'     => true,                      // strict false prunes the tab
        'icon'        => [                           // optional (1.1.0+): leading / trailing
            'leading' => ['icon' => 'fas fa-book'],  // host app supplies icon font CSS
        ],
    ],
],
PHP;
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Site bundle — "Integration Guide" tab via direct action match ("integration")',
    'note' => 'Served by <code>SiteController::actionIntegration()</code> and highlighted by the '
        . '<strong>Integration Guide</strong> tab in the <code>site</code> registry bundle.',
]) ?>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h1 class="h5 mb-3">1. Layout integration</h1>
                <pre class="demo-code"><code><?= Html::encode($widgetSnippet) ?></code></pre>
                <p class="small text-body-secondary mt-3 mb-0">
                    The widget outputs the <code>&lt;ul class="sub-menu-location-tabs"&gt;</code> markup
                    and registers its own scoped tab CSS onto the view.
                </p>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h1 class="h5 mb-3">2. Registry configuration</h1>
                <pre class="demo-code"><code><?= Html::encode($registrySnippet) ?></code></pre>
                <p class="small text-body-secondary mt-3 mb-0">
                    Full option-by-option documentation with inline comments lives in
                    <code>components/EltabsMenuRegistry.php</code>. The optional <code>icon</code> key (1.1.0+)
                    renders leading/trailing icon classes; this demo loads Font Awesome 6 from CDN in
                    <code>AppAsset</code>, while the widget itself bundles no icon library.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mt-3">
    <div class="card-body">
        <h2 class="h6">Package source</h2>
        <p class="small mb-0">
            <?= Html::a(
                'github.com/isiikoivan/yii2-eltab-menu',
                'https://github.com/isiikoivan/yii2-eltab-menu',
                ['target' => '_blank', 'rel' => 'noopener'],
            ) ?>
        </p>
    </div>
</div>
