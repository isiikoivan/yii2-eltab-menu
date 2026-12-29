<?php

declare(strict_types=1);

namespace tests\unit\widgets;

use Isiikoivan\Yii2EltabMenu\EltabMenuWidget;
use PHPUnit\Framework\TestCase;
use Yii;
use yii\base\Action;
use yii\web\Application;
use yii\web\Controller;
use yii\web\View;

/**
 * Tests icon rendering in the widget view and verifies that tabs without icons
 * keep the exact 1.0 anchor markup behavior.
 */
final class EltabMenuIconTest extends TestCase
{
    /** @var bool Whether this test created Yii::$app itself */
    private $ownsApp = false;

    /** @var yii\base\Controller|null */
    private $previousController;

    /** @var array<string, string|null> Original $_SERVER values backed up per test */
    private $previousServerVars = [];

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['REQUEST_URI', 'SCRIPT_NAME'] as $key) {
            $this->previousServerVars[$key] = isset($_SERVER[$key]) ? $_SERVER[$key] : null;
        }
        $_SERVER['REQUEST_URI'] = '/exams-test/grade-sheet';
        $_SERVER['SCRIPT_NAME'] = '/index.php';

        if (Yii::$app === null) {
            $this->ownsApp = true;
            new Application([
                'id' => 'eltab-icon-test',
                'basePath' => dirname(dirname(dirname(__DIR__))),
                'runtimePath' => dirname(dirname(dirname(__DIR__))) . '/runtime',
                'components' => [
                    'request' => [
                        'scriptUrl' => '/index.php',
                        'baseUrl' => '',
                        'url' => '/exams-test/grade-sheet',
                        'cookieValidationKey' => 'test',
                        'enableCsrfValidation' => false,
                    ],
                    'urlManager' => [
                        'enablePrettyUrl' => false,
                        'showScriptName' => false,
                        'scriptUrl' => '/index.php',
                    ],
                ],
            ]);
            // Do not let Yii's global error/exception handlers intercept PHPUnit assertions.
            restore_error_handler();
            restore_exception_handler();
        }

        $this->previousController = Yii::$app->controller;
        Yii::$app->request->setUrl('/exams-test/grade-sheet');
    }

    protected function tearDown(): void
    {
        foreach ($this->previousServerVars as $key => $value) {
            if ($value === null) {
                unset($_SERVER[$key]);
            } else {
                $_SERVER[$key] = $value;
            }
        }

        if (Yii::$app !== null) {
            Yii::$app->controller = $this->previousController;
        }

        if ($this->ownsApp) {
            Yii::$app = null;
        }

        parent::tearDown();
    }

    private function renderView(array $items): string
    {
        $viewFile = (new \ReflectionClass(EltabMenuWidget::class))->getFileName();
        $viewFile = dirname((string) $viewFile) . '/views/el-tab-menu.php';

        return (new View())->renderFile($viewFile, ['items' => $items]);
    }

    public function testTabWithoutIconRendersCleanAnchorWithoutEmptyIconTags(): void
    {
        $html = $this->renderView([
            'roster' => [
                'label' => 'Student Roster',
                'url' => '/student/index',
                'active' => true,
            ],
        ]);

        $this->assertStringNotContainsString('<i', $html);
        $this->assertStringNotContainsString('Label Not Set', $html);
        $this->assertStringNotContainsString('encode=', $html);
        $this->assertStringContainsString('<li class="clink_location active" id="tab-roster">', $html);
        $this->assertStringContainsString('<a href="/student/index">Student Roster</a>', $html);
    }

    public function testMissingLabelFallsBackToEmptyStringNotDebugText(): void
    {
        $html = $this->renderView([
            'unlabeled' => [
                'url' => '/student/index',
            ],
        ]);

        $this->assertStringNotContainsString('Label Not Set', $html);
        $this->assertMatchesRegularExpression('/<a[^>]*><\/a>/', $html);
        $this->assertStringNotContainsString('<i', $html);
    }

    public function testLeadingAndTrailingIconsRenderInOrderAndOnlyWhenConfigured(): void
    {
        $html = $this->renderView([
            'grade-sheet' => [
                'label' => 'Grade <Sheet>',
                'url' => '/exams-test/grade-sheet',
                'icon' => [
                    'leading' => [
                        'icon' => 'fas fa-book',
                        'style' => 'margin-right:5px;color:blue',
                    ],
                    'trailing' => [
                        'icon' => 'fas fa-home',
                    ],
                ],
            ],
        ]);

        $leading = '<i class="fas fa-book eltab-icon-leading" style="margin-right:5px;color:blue" aria-hidden="true"></i>';
        $label = 'Grade &lt;Sheet&gt;';
        $trailing = '<i class="fas fa-home eltab-icon-trailing" aria-hidden="true"></i>';

        $this->assertStringContainsString($leading . $label . $trailing, $html);
        $this->assertSame(2, substr_count($html, '<i '));
    }

    public function testLeadingOnlyIconOmitsTrailingElement(): void
    {
        $html = $this->renderView([
            'school' => [
                'label' => 'School',
                'url' => '/school/index',
                'icon' => [
                    'leading' => ['icon' => 'bi bi-building'],
                ],
            ],
        ]);

        $this->assertSame(1, substr_count($html, '<i '));
        $this->assertStringContainsString(
            '<i class="bi bi-building eltab-icon-leading" aria-hidden="true"></i>School</a>',
            $html
        );
    }

    public function testIconAttributesAreHtmlEncodedAgainstAttributeInjection(): void
    {
        $html = $this->renderView([
            'xss' => [
                'label' => 'Safe',
                'url' => '/school/index',
                'icon' => [
                    'leading' => [
                        'icon' => 'fas fa-book" onmouseover="alert(1)',
                        'style' => 'color:red;" onload="alert(2)',
                    ],
                ],
            ],
        ]);

        $this->assertStringNotContainsString('onmouseover="alert(1)"', $html);
        $this->assertStringNotContainsString('onload="alert(2)"', $html);
        $this->assertStringContainsString('&quot; onmouseover=&quot;alert(1)', $html);
    }

    public function testNonArrayIconConfigIsIgnoredWithoutErrors(): void
    {
        $html = $this->renderView([
            'string-icon' => [
                'label' => 'String icon',
                'url' => '/school/index',
                'icon' => 'fas fa-book',
            ],
        ]);

        $this->assertStringNotContainsString('<i', $html);
        $this->assertStringContainsString('>String icon</a>', $html);
    }

    public function testWidgetRunRendersConfiguredIconsAndMarksActiveTab(): void
    {
        $controller = new Controller('exams-test', Yii::$app);
        $controller->action = new Action('grade-sheet', $controller);
        Yii::$app->controller = $controller;

        $html = EltabMenuWidget::widget([
            'items' => [
                'grade-sheet' => [
                    'label' => 'Grade Sheet',
                    'url' => ['/exams-test/grade-sheet'],
                    'controllers' => ['exams-test'],
                    'actions' => ['grade-sheet'],
                    'icon' => [
                        'leading' => ['icon' => 'fas fa-book'],
                    ],
                ],
                'plain' => [
                    'label' => 'Plain',
                    'url' => ['/exams-test/index'],
                ],
            ],
        ]);

        $this->assertStringContainsString('<li class="clink_location active" id="tab-grade-sheet">', $html);
        $this->assertStringContainsString('<i class="fas fa-book eltab-icon-leading" aria-hidden="true"></i>Grade Sheet', $html);
        $this->assertSame(1, substr_count($html, '<i '));
        $this->assertStringContainsString('>Plain</a>', $html);
    }
}
