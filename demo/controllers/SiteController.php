<?php

declare(strict_types=1);

namespace app\controllers;

use app\components\DemoDataStore;
use Yii;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

/**
 * SiteController
 * --------------
 * Landing + documentation pages for the Eltabs Menu demo template.
 *
 * Like every other module in this demo, these pages are routed through the
 * EltabMenuWidget tab menu using the "site" bundle in
 * app\components\EltabsMenuRegistry:
 *   - index       -> "Demo Home" tab
 *   - features    -> "Feature Matrix" tab
 *   - integration -> "Integration Guide" tab
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
        ];
    }

    /**
     * OVERVIEW: direct Pass 1 match on the site bundle's "overview" tab.
     */
    public function actionIndex(): string
    {
        return $this->render('index');
    }

    /**
     * FEATURE MATRIX: every widget capability with a live demo link.
     */
    public function actionFeatures(): string
    {
        return $this->render('features');
    }

    /**
     * INTEGRATION GUIDE: layout call + registry configuration snippets.
     */
    public function actionIntegration(): string
    {
        return $this->render('integration');
    }

    /**
     * DEMO CONTROL: toggles the "Admin mode" session flag used by the registry
     * to compute the `visible` option of the "Fees & Balances" tab.
     *
     * In a real application visibility would come from RBAC / user roles
     * (e.g. Yii::$app->user->can('view-fees')) instead of a demo toggle.
     */
    public function actionToggleAdmin(): Response
    {
        $current = (bool)Yii::$app->session->get('demo_is_admin', true);
        $isAdmin = !$current;
        Yii::$app->session->set('demo_is_admin', $isAdmin);
        Yii::$app->session->setFlash(
            'info',
            $isAdmin
                ? 'Admin mode is ON: the "Fees & Balances" tab is visible (visible => true).'
                : 'Admin mode is OFF: the "Fees & Balances" tab is pruned (visible => false). Direct URL access still works — visibility only controls the tab entry.',
        );

        return $this->redirect(Yii::$app->request->referrer ?: ['site/index']);
    }

    /**
     * DEMO CONTROL: clears the session-backed static CRUD collections so the
     * seeds in DemoDataStore are reloaded on the next request.
     */
    public function actionResetDemo(): Response
    {
        DemoDataStore::reset();
        Yii::$app->session->setFlash('success', 'Static demo data was reset to its original seed rows.');

        return $this->redirect(Yii::$app->request->referrer ?: ['site/index']);
    }
}
