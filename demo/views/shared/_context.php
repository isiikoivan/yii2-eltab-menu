<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $feature Short title of the widget feature shown on this page */
/** @var string $note Trusted HTML explanation written by demo views */

use yii\helpers\Html;

$controllerId = Yii::$app->controller->id;
$actionId = Yii::$app->controller->action->id;
$currentUrl = Yii::$app->request->url;
$referrer = Yii::$app->request->referrer;
?>
<div class="card demo-context-card mb-3">
    <div class="card-body py-3">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <span class="badge text-bg-primary">EltabMenuWidget demo</span>
            <strong><?= Html::encode($feature) ?></strong>
        </div>

        <div class="small demo-route-facts mb-2">
            <div>
                <code>controller-&gt;id</code> = <code><?= Html::encode($controllerId) ?></code>
                &nbsp;&middot;&nbsp;
                <code>controller-&gt;action-&gt;id</code> = <code><?= Html::encode($actionId) ?></code>
            </div>
            <div>
                <code>request-&gt;url</code> = <code><?= Html::encode($currentUrl) ?></code>
                <br>
                <code>request-&gt;referrer</code> = <code><?= Html::encode($referrer ?: '(none)') ?></code>
            </div>
        </div>

        <div class="small"><?= $note ?></div>
    </div>
</div>
