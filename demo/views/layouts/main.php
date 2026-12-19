<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $content */

use app\components\EltabsMenuRegistry;
use app\widgets\Alert;
use Isiikoivan\Yii2EltabMenu\EltabMenuWidget;
use yii\helpers\Html;

// Controller ID determines which registry bundle is passed to the widget.
// Examples in this demo: "school", "student", "exams-test".
$currentControllerId = Yii::$app->controller->id;

// Ask the registry demo class for the tab bundle of the current controller.
// Controllers without a bundle (e.g. "site") receive an empty array.
$dynamicTabs = EltabsMenuRegistry::getTabs($currentControllerId);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100" data-bs-theme="light">
<head>
    <?= $this->render('_head') ?>
    <?php $this->head() ?>
    <title><?= Html::encode($this->title) ?></title>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<main id="main" class="flex-grow-1" role="main">
    <div class="container-fluid demo-shell">
        <div class="row g-0">
            <div class="col-lg-2 demo-sidebar-col">
                <?= $this->render('_sidebar') ?>
            </div>

            <div class="col-lg-10 demo-content">
                <div class="dynamic-tabs-navigation-frame">
                    <?php if (!empty($dynamicTabs)): ?>
                        <?php
                        // ---------------------------------------------------------
                        // ELTABS MENU WIDGET — the ONLY integration call needed.
                        //
                        // `items`        : required tab configuration bundle from
                        //                  the registry (see components/EltabsMenuRegistry.php)
                        // `controllerId` : optional. If omitted, EltabMenuWidget::init()
                        //                  automatically uses Yii::$app->controller->id.
                        //                  It is also the fallback scope for tab items
                        //                  that do not declare their own `controllers`.
                        //
                        // The widget handles visibility pruning, Pass 1 direct action
                        // matching, Pass 2 ref fallback matching, active class injection,
                        // and renders its own <ul class="sub-menu-location-tabs"> markup.
                        // ---------------------------------------------------------
                        echo EltabMenuWidget::widget([
                            'controllerId' => $currentControllerId,
                            'items' => $dynamicTabs,
                        ]);
                        ?>
                    <?php else: ?>
                        <div class="alert alert-secondary small mb-3">
                            No tab bundle is registered in <code>components/EltabsMenuRegistry.php</code>
                            for controller <code><?= Html::encode($currentControllerId) ?></code>,
                            so <code>EltabsMenuWidget::widget()</code> would render nothing here.
                        </div>
                    <?php endif; ?>
                </div>

                <?= Alert::widget() ?>

                <?= $content ?>
            </div>
        </div>
    </div>
</main>

<?= $this->render('_footer') ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
