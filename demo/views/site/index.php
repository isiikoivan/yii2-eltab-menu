<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Eltabs Menu — Demo Home';
?>


<h6 class="alert alert-success fw-bold m-2">
    This demo demonstrates running the project on port 8081:
    <code>php yii serve 127.0.0.1 --port 8081</code>
</h6>

<?= $this->render('//shared/_context', [
    'feature' => 'Site bundle — every site page is routed into the tab menu too',
    'note' => 'The <code>site</code> controller has its own bundle in <code>components/EltabsMenuRegistry.php</code> '
        . 'with tabs for <strong>Demo Home</strong> (<code>index</code>), <strong>Feature Matrix</strong> '
        . '(<code>features</code>) and <strong>Integration Guide</strong> (<code>integration</code>). '
        . 'All three are direct Pass 1 matches — the widget is not limited to CRUD controllers.',
]) ?>

<div class="demo-hero mb-4">
    <div class="badge text-bg-light mb-2">Yii2 extension demo template</div>
    <h1 class="display-6 fw-bold mb-2">Eltabs Dynamic Menu &amp; Contextual State Tracker</h1>
    <p class="mb-0 opacity-75">
        A live, fully commented demonstration of every option in the current <code>EltabMenuWidget</code>
        version, backed by static session CRUD data (no database needed).
    </p>

</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card demo-feature-card h-100 shadow-sm">
            <div class="card-body">
                <div class="demo-feature-icon">1</div>
                <h2 class="h5">Direct action matching (Pass 1)</h2>
                <p class="small text-body-secondary">
                    Explicit <code>controllers</code> + <code>actions</code> lists highlight tabs
                    immediately for CRUD routes such as <code>index</code>, <code>create</code>,
                    <code>update</code>, <code>view</code>, <code>delete</code>.
                </p>
                <?= Html::a('Open School module', ['/school/index'], ['class' => 'btn btn-sm btn-primary']) ?>
                <?= Html::a('Open Student CRUD', ['/student/index'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card demo-feature-card h-100 shadow-sm">
            <div class="card-body">
                <div class="demo-feature-icon">2</div>
                <h2 class="h5">Fallback tracking (Pass 2)</h2>
                <p class="small text-body-secondary">
                    When no direct action matches, <code>ref</code> tokens are scanned against the current URL
                    and the HTTP Referer for actions allowed by <code>refActions</code> (explicit or
                    auto-reflected).
                </p>
                <?= Html::a('URL ref token demo', ['/student/report-card', 'ref' => 'report-cards'], ['class' => 'btn btn-sm btn-success']) ?>
                <?= Html::a('Auto-reflect demo', ['/exams-test/results', 'ref' => 'results'], ['class' => 'btn btn-sm btn-outline-success']) ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card demo-feature-card h-100 shadow-sm">
            <div class="card-body">
                <div class="demo-feature-icon">3</div>
                <h2 class="h5">Visibility &amp; naming</h2>
                <p class="small text-body-secondary">
                    Toggle <strong>Admin mode</strong> in the sidebar to prune the Fees tab via
                    <code>'visible' =&gt; false</code>. Visit <code>exams-test/grade-sheet</code> to see
                    <code>actionGradeSheet()</code> mapped to kebab-case action ID.
                </p>
                <?= Html::a('CamelCase → kebab demo', ['/exams-test/grade-sheet'], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                <?= Html::a('Toggle admin mode', ['/site/toggle-admin'], ['class' => 'btn btn-sm btn-outline-warning']) ?>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="h6 mb-1">Continue exploring</h2>
            <p class="small text-body-secondary mb-0">
                Open the other site tabs for the complete feature matrix and copy-paste integration snippets.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <?= Html::a('Feature matrix →', ['features'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
            <?= Html::a('Integration guide →', ['integration'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
        </div>
    </div>
</div>
