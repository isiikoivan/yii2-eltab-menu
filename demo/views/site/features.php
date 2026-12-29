<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Feature Matrix — Eltabs Menu demo';
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Site bundle — "Feature Matrix" tab via direct action match ("features")',
    'note' => 'This documentation page is served by <code>SiteController::actionFeatures()</code> and routed '
        . 'through the same tab bundle as the rest of the demo. Direct Pass 1 match on action '
        . '<code>features</code>.',
]) ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h1 class="h4 mb-3">Everything demonstrated in this template</h1>
        <div class="table-responsive">
            <table class="table table-sm align-middle small mb-0">
                <thead>
                <tr>
                    <th>Widget capability / option</th>
                    <th>Where to see it live</th>
                    <th>What to observe</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td><code>actions</code> direct Pass 1 match</td>
                    <td><?= Html::a('Students CRUD', ['/student/index']) ?></td>
                    <td>Student Roster tab stays active across index/view/create/update/delete.</td>
                </tr>
                <tr>
                    <td><code>controllers</code> omitted → <code>controllerId</code> fallback</td>
                    <td><?= Html::a('School Info', ['/school/index']) ?></td>
                    <td>School bundle items rely on the widget/current controller ID.</td>
                </tr>
                <tr>
                    <td><code>controllers</code> multi-ID whitelist</td>
                    <td><?= Html::a('Grade Sheet', ['/exams-test/grade-sheet']) ?> / <?= Html::a('Students', ['/student/index']) ?></td>
                    <td>Grade Sheet tab appears in both bundles; active only where controller + action match.</td>
                </tr>
                <tr>
                    <td><code>icon.leading</code> only (1.1.0+)</td>
                    <td><?= Html::a('Students', ['/student/index']) ?> / <?= Html::a('School Info', ['/school/index']) ?></td>
                    <td>Icon before label only (<code>fa-users</code>, <code>fa-school</code>, <code>fa-clipboard-list</code>), using default spacing with no inline <code>style</code>.</td>
                </tr>
                <tr>
                    <td><code>icon.trailing</code> only (1.1.0+)</td>
                    <td><?= Html::a('Attendance', ['/student/attendance']) ?> / <?= Html::a('Classes', ['/school/classes']) ?></td>
                    <td>Icon after label only (<code>fa-calendar-check</code>, <code>fa-layer-group</code>), using default spacing with no inline <code>style</code>.</td>
                </tr>
                <tr>
                    <td><code>icon.leading</code> + <code>icon.trailing</code> (1.1.0+)</td>
                    <td><?= Html::a('Grade Sheet', ['/exams-test/grade-sheet']) ?> / <?= Html::a('Terms', ['/school/terms']) ?></td>
                    <td>Both positions together: custom inline styles on Grade Sheet vs default spacing on Terms.</td>
                </tr>
                <tr>
                    <td><code>icon</code> omitted</td>
                    <td><?= Html::a('Demo Home', ['/site/index']) ?> / <?= Html::a('Students', ['/student/index']) ?></td>
                    <td>Tabs without <code>icon</code> render no <code>&lt;i&gt;</code> tags (identical anchor markup to 1.0.0). Font Awesome 6 CSS is loaded from CDN by <code>AppAsset</code>.</td>
                </tr>
                <tr>
                    <td>kebab-case action IDs for camelCase methods</td>
                    <td><?= Html::a('School Classes', ['/school/classes']) ?> / <?= Html::a('Grade Sheet', ['/exams-test/grade-sheet']) ?></td>
                    <td><code>actionCreateClass()</code> → <code>create-class</code>; <code>actionGradeSheet()</code> → <code>grade-sheet</code>.</td>
                </tr>
                <tr>
                    <td>Explicit top-level <code>refActions</code></td>
                    <td><?= Html::a('Report Cards', ['/student/report-card', 'ref' => 'report-cards']) ?></td>
                    <td>Pass 2 whitelists current action <code>report-card</code>; URL token matches <code>ref=report-cards</code>.</td>
                </tr>
                <tr>
                    <td><code>ref</code> matched from HTTP Referer</td>
                    <td>Click <em>Continue to Archive</em> from Report Cards</td>
                    <td>Archive URL has no token, but referrer does → Report Cards tab stays active.</td>
                </tr>
                <tr>
                    <td>Auto-reflected <code>refActions</code> (key omitted)</td>
                    <td><?= Html::a('Exam Results', ['/exams-test/results', 'ref' => 'results']) ?></td>
                    <td><code>actionResults()</code> auto-harvested to <code>results</code>; URL token matches.</td>
                </tr>
                <tr>
                    <td><code>visible</code> strict boolean pruning</td>
                    <td><?= Html::a('Students', ['/student/index']) ?> + sidebar role toggle</td>
                    <td>Guest mode removes Fees tab; direct URL still loads (menu visibility ≠ access control).</td>
                </tr>
                <tr>
                    <td>Static CRUD data (session)</td>
                    <td>School classes, Students, Exams</td>
                    <td>Create/edit/delete records; use sidebar "Reset static CRUD data" to restore seeds.</td>
                </tr>
                <tr>
                    <td>Site documentation pages in tabs</td>
                    <td>Demo Home / Feature Matrix / Integration Guide</td>
                    <td>SiteController pages use the same widget tab bundle as CRUD modules.</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
