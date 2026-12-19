<?php

/** @var yii\web\View $this */
/** @var string|null $referrer */
/** @var string $currentUrl */

use yii\helpers\Html;

$this->title = 'Archive — Pass 2 referrer fallback demo';

$hasRefInUrl = strpos($currentUrl, 'ref=report-cards') !== false;
$hasRefInReferrer = $referrer !== null && strpos($referrer, 'ref=report-cards') !== false;
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Pass 2 — `ref` fallback matched against the HTTP Referer',
    'note' => 'Current action <code>archive</code> is listed in the explicit <code>refActions</code> whitelist. '
        . 'The tab has no direct <code>actions</code> match here. Pass 2 checks the referrer URL first, then the '
        . 'current URL, looking for the tab\'s <code>ref</code> token <code>ref=report-cards</code>. Arriving from '
        . 'the Report Cards page keeps the token in the HTTP Referer even though the address bar no longer shows it.',
]) ?>

<h1 class="h3 mb-3">Archive</h1>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <dl class="row mb-0 small">
            <dt class="col-sm-4">Current URL contains <code>ref=report-cards</code>?</dt>
            <dd class="col-sm-8">
                <span class="badge <?= $hasRefInUrl ? 'text-bg-success' : 'text-bg-secondary' ?>">
                    <?= $hasRefInUrl ? 'yes' : 'no' ?>
                </span>
            </dd>

            <dt class="col-sm-4">Referrer contains <code>ref=report-cards</code>?</dt>
            <dd class="col-sm-8">
                <span class="badge <?= $hasRefInReferrer ? 'text-bg-success' : 'text-bg-secondary' ?>">
                    <?= $hasRefInReferrer ? 'yes' : 'no' ?>
                </span>
            </dd>
        </dl>
    </div>
</div>

<?php if ($hasRefInUrl || $hasRefInReferrer): ?>
    <div class="alert alert-success">
        The <strong>Report Cards (ref fallback)</strong> tab should be highlighted above even though the
        current action is <code>archive</code>. Pass 2 matched the <code>ref</code> token in the
        <?= $hasRefInUrl ? 'current URL' : 'HTTP Referer' ?>.
    </div>
<?php else: ?>
    <div class="alert alert-warning">
        You opened this page directly (no token in the URL or referrer), so Pass 2 finds no match and
        <strong>no</strong> tab is highlighted. This is expected. Start from
        <?= Html::a(
            'Report Cards (?ref=report-cards)',
            ['report-card', 'ref' => 'report-cards'],
        ) ?>
        and click the Archive link there to see the referrer fallback work.
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h6">Archived report card records (static demo list)</h2>
        <p class="small text-body-secondary mb-3">
            This page just proves the URL can be completely different from the tab's target URL
            (<code>/student/report-card?ref=report-cards</code>) while the tab remains highlighted via
            referrer sniffing.
        </p>
        <?= Html::a('Back to report cards', ['report-card', 'ref' => 'report-cards'], ['class' => 'btn btn-sm btn-outline-success']) ?>
        <?= Html::a('Back to student roster', ['index'], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
    </div>
</div>
