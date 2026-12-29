<?php

declare(strict_types=1);

namespace app\components;

use Yii;

/**
 * =============================================================================
 * ELTABS MENU REGISTRY — DEMO CONFIGURATION AND LIVING DOCUMENTATION
 * =============================================================================
 *
 * This file is the single place where the demo's tab menus are declared and where
 * every supported option of the CURRENT `EltabMenuWidget` version is demonstrated.
 *
 * The layout (`views/layouts/main.php`) does exactly this:
 *
 *     $tabs = EltabsMenuRegistry::getTabs(Yii::$app->controller->id);
 *     echo EltabMenuWidget::widget(['items' => $tabs]);
 *
 * -----------------------------------------------------------------------------
 * HOW THE WIDGET PROCESSES THIS ARRAY
 * -----------------------------------------------------------------------------
 * The array returned by getTabs($controllerId) is passed as the widget's `items`
 * property. Its shape is:
 *
 *   [
 *       'refActions' => [...],   // OPTIONAL special top-level key (never rendered)
 *       '<tab-id>'   => [...],   // every other top-level key is one tab item
 *       '<tab-id>'   => [...],
 *   ]
 *
 * 1. `refActions` (optional, array of action IDs)
 *    - Stripped from the array before rendering (it can never become a broken tab).
 *    - Acts as the Pass 2 whitelist: the `ref` fallback scanner ONLY runs when the
 *      currently executing action ID is present in this list.
 *    - If the key is OMITTED, the widget reflects the current controller object and
 *      harvests the IDs of all public `actionXxx()` methods automatically, adding:
 *        a) the kebab-case route ID, e.g. actionGradeSheet() -> "grade-sheet"
 *        b) the camelCase variant,   e.g. actionGradeSheet() -> "gradeSheet"
 *      It also merges the keys returned by the controller's actions() map
 *      (standalone external actions).
 *
 * 2. Each tab item supports these keys:
 *
 *    | Key           | Type        | Required | What the widget does with it
 *    | ------------- | ----------- | -------- | ----------------------------
 *    | `label`       | string      | yes      | Rendered HTML-encoded inside <a>.
 *    | `url`         | array|string| yes      | Passed straight to yii\helpers\Url::to().
 *    | `controllers` | array|string| no       | Whitelist of controller IDs for Pass 1.
 *    |               |             |          | If OMITTED, the widget falls back to
 *    |               |             |          | its `controllerId` property (which itself
 *    |               |             |          | defaults to Yii::$app->controller->id).
 *    | `actions`     | array       | no       | Action IDs that directly activate this tab
 *    |               |             |          | in Pass 1 (controller must also match).
 *    |               |             |          | Use URL/kebab-case IDs: "create-class",
 *    |               |             |          | "report-card" — not "createClass".
 *    | `ref`         | string      | no       | Substring token used in Pass 2 fallback
 *    |               |             |          | scanning of referrer and current URL.
 *    | `visible`     | bool        | no       | ONLY strict `false` prunes the tab.
 *    |               |             |          | Any other value (true, null, 0, ...) renders.
 *    |               |             |          | Compute RBAC in this registry, e.g.
 *    |               |             |          | 'visible' => Yii::$app->user->can('...').
 *    |               |             |          | Closures are NOT called by this version.
 *    | `icon`        | array       | no       | Optional leading/trailing icons (1.1.0+):
 *    |               |             |          | 'leading' and/or 'trailing' sub-arrays, each with
 *    |               |             |          | 'icon' (CSS classes, e.g. 'fas fa-book') and
 *    |               |             |          | optional 'style' (inline CSS string).
 *    |               |             |          | Only non-empty icon classes render <i>.
 *    |               |             |          | Host app must load the icon library CSS
 *    |               |             |          | (this demo loads Font Awesome 6 via AppAsset CDN).
 *
 * 3. MATCHING ENGINE — PASS 1 (direct match)
 *    For every visible item, the widget checks:
 *       controllerMatch = in_array(currentControllerId, item controllers)  [or fallback]
 *       actionMatch     = in_array(currentActionId, item actions)
 *    If both are true, `active` is set to true.
 *    NOTE: Pass 1 does NOT stop after the first hit, so keep the `actions` lists
 *    of tabs sharing a controller DISJOINT, otherwise several tabs can light up.
 *
 * 4. MATCHING ENGINE — PASS 2 (`ref` fallback)
 *    Runs ONLY IF no tab was activated in Pass 1 AND the current action ID is in
 *    `refActions`. It iterates the remaining visible items in array order:
 *       - item has `ref`
 *       - `ref` is a substring of the HTTP Referer (natural click transitions)
 *         OR of the current request URL (refresh / deep link / bookmark)
 *       - first match wins, sets active, and `break`s (strict single active tab).
 *
 * 5. Other details worth knowing
 *    - The widget overwrites `active` on every request; do not pass it yourself.
 *    - Hidden (`visible === false`) items are unset before Pass 1, so they can
 *      never become active.
 *    - If `items` is empty the widget returns an empty string.
 *    - The tab <li> gets `id="tab-{tab-id}"` and class `clink_location` (+ `active`).
 *    - The `controllerId` property passed to the widget is only a fallback for
 *      items that lack `controllers`; Pass 1 always compares against the actual
 *      current controller ID (Yii::$app->controller->id).
 * =============================================================================
 */
class EltabsMenuRegistry
{
    /**
     * Return the tab configuration bundle for the given controller ID.
     *
     * @param string $key Current controller ID (e.g. "school", "student", "exams-test")
     * @return array
     */
    public static function getTabs(string $key): array
    {
        // ---------------------------------------------------------------------
        // Shared tab definition used in TWO controller bundles.
        // It demonstrates:
        //   - the `controllers` whitelist containing multiple IDs: rendered on
        //     both "student" and "exams-test" bundles, active when the current
        //     controller is allowed AND the action is "grade-sheet";
        //   - BOTH leading and trailing icons together, with custom inline styles.
        // ---------------------------------------------------------------------
        $gradeSheetTab = [
            'label'       => 'Grade Sheet',
            'url'         => ['/exams-test/grade-sheet'],
            'controllers' => ['student', 'exams-test'],
            'actions'     => ['grade-sheet'],
            'visible'     => true,
            // Demonstrates optional leading and trailing icons (requires icon font CSS
            // in the host app — loaded from Font Awesome 6 CDN in AppAsset).
            'icon'        => [
                'leading' => [
                    'icon'  => 'fas fa-book'
                ],
                'trailing' => [
                    'icon'  => 'fas fa-home'
                   ],
            ],
        ];

        $configs = [
            // =================================================================
            // BUNDLE 0: SITE CONTROLLER (DEMO DOCUMENTATION PAGES)
            // Demonstrates that the demo landing/documentation pages use the
            // same tab widget too — SiteController is not rendered as a
            // separate "default" page outside the tab navigation system.
            // =================================================================
            'site' => [
                'overview' => [
                    'label'       => 'Demo Home',
                    'url'         => ['/site/index'],
                    'controllers' => ['site'],
                    'actions'     => ['index'],
                    'visible'     => true,
                ],

                'features' => [
                    'label'       => 'Feature Matrix',
                    'url'         => ['/site/features'],
                    'controllers' => ['site'],
                    'actions'     => ['features'],
                ],

                'integration' => [
                    'label'       => 'Integration Guide',
                    'url'         => ['/site/integration'],
                    'controllers' => ['site'],
                    'actions'     => ['integration'],
                ],
            ],

            // =================================================================
            // BUNDLE 1: SCHOOL CONTROLLER
            // Demonstrates:
            //   - `controllers` OMITTED -> falls back to widget `controllerId`
            //     (which defaults to the current controller ID, "school").
            //   - kebab-case action IDs for multi-word action methods:
            //     actionCreateClass() => action ID "create-class".
            //   - `refActions` OMITTED -> auto reflection is used for Pass 2
            //     (not needed here because every school tab matches directly).
            //   - Icon variations WITHOUT inline `style`: leading-only, trailing-only,
            //     and both positions (widget CSS supplies default 5px spacing).
            // =================================================================
            'school' => [
                'overview' => [
                    'label' => 'School Info',
                    'url'   => ['/school/index'],
                    // No `controllers` key -> uses widget controllerId fallback.
                    // Because the layout passes the current controller ID, this
                    // only matches when the current controller is "school".
                    'actions' => ['index'],
                    'visible' => true,
                    // Leading icon only.
                    'icon' => [
                        'leading' => [
                            'icon' => 'fas fa-school',
                        ],
                    ],
                ],

                'classes' => [
                    'label' => 'Classes & Rooms',
                    'url'   => ['/school/classes'],
                    // All four routes belonging to the Classes workflow are
                    // listed here so the tab stays highlighted through CRUD.
                    // They are kebab-case URL/action IDs, NOT method names.
                    'actions' => ['classes', 'create-class', 'update-class', 'delete-class'],
                    // Optional Pass 2 token: would keep this tab active if the
                    // current action is harvested in refActions and either the
                    // referrer or current URL contains "ref=classes".
                    'ref' => 'ref=classes',
                    // Trailing icon only.
                    'icon' => [
                        'trailing' => [
                            'icon' => 'fas fa-layer-group',
                        ],
                    ],
                ],

                'terms' => [
                    'label'   => 'Terms & Calendar',
                    'url'     => ['/school/terms'],
                    'actions' => ['terms'],
                    // Both icons, relying on default spacing (no `style` keys).
                    'icon' => [
                        'leading' => [
                            'icon' => 'fas fa-calendar-days',
                        ],
                        'trailing' => [
                            'icon' => 'fas fa-clock',
                        ],
                    ],
                ],
            ],

            // =================================================================
            // BUNDLE 2: STUDENT CONTROLLER
            // Demonstrates:
            //   - Explicit `refActions` whitelist (top-level key).
            //   - Explicit `controllers` whitelist with a single controller.
            //   - Direct Pass 1 matching across a full CRUD workflow.
            //   - Pass 2 `ref` matching via current URL (report-card page).
            //   - Pass 2 `ref` persistence via HTTP Referer (archive page).
            //   - `visible` boolean pruning controlled by the sidebar role toggle.
            //   - Side-by-side icon showcase: leading-only (Roster), trailing-only
            //     (Attendance), icon-free tabs (Fees, Report Cards), and both icons
            //     with inline styles on the shared Grade Sheet tab.
            // =================================================================
            'student' => [
                // Explicit Pass 2 whitelist. Current action ID must appear here
                // for ANY `ref` fallback to run. Notice kebab-case entries like
                // "report-card" (route), not the method suffix "ReportCard".
                'refActions' => [
                    'index', 'view', 'create', 'update', 'delete',
                    'attendance', 'fees',
                    'report-card',
                    'archive',
                ],

                'roster' => [
                    'label'       => 'Student Roster',
                    'url'         => ['/student/index'],
                    'controllers' => ['student'],
                    // Pass 1: highlighted on every Student CRUD page.
                    'actions'     => ['index', 'view', 'create', 'update', 'delete'],
                    // `ref` token kept as an extra safety net for odd entry points.
                    'ref'         => 'ref=students',
                    'visible'     => true,
                    // Leading icon only (default spacing).
                    'icon'        => [
                        'leading' => [
                            'icon' => 'fas fa-users',
                        ],
                    ],
                ],

                'attendance' => [
                    'label'       => 'Attendance',
                    'url'         => ['/student/attendance'],
                    'controllers' => ['student'],
                    'actions'     => ['attendance'],
                    'ref'         => 'ref=attendance',
                    // Trailing icon only (default spacing).
                    'icon'        => [
                        'trailing' => [
                            'icon' => 'fas fa-calendar-check',
                        ],
                    ],
                ],

                'fees' => [
                    'label'       => 'Fees & Balances',
                    'url'         => ['/student/fees'],
                    'controllers' => ['student'],
                    'actions'     => ['fees'],
                    'ref'         => 'ref=fees',
                    // -----------------------------------------------------
                    // VISIBILITY PRUNING DEMO
                    // The widget removes this tab only when this evaluates to
                    // strict boolean false. Toggle "Admin mode" in the sidebar
                    // to see this tab disappear/reappear.
                    // In a real app use e.g.:
                    //     'visible' => Yii::$app->user->can('view-fees'),
                    // Remember: compute the boolean HERE; this widget version
                    // does not execute closures passed as `visible`.
                    // -----------------------------------------------------
                    'visible'     => (bool)Yii::$app->session->get('demo_is_admin', true),
                ],

                'report-cards' => [
                    'label'       => 'Report Cards (ref fallback)',
                    // Link already carries the token so Pass 2 can match the
                    // current URL on a direct visit / refresh / bookmark.
                    'url'         => ['/student/report-card', 'ref' => 'report-cards'],
                    'controllers' => ['student'],
                    // NO `actions` key on purpose: Pass 1 can never activate
                    // this tab. Activation relies entirely on Pass 2:
                    //   current action "report-card" is in refActions above,
                    //   and current URL contains substring "ref=report-cards".
                    'ref'         => 'ref=report-cards',
                    'visible'     => true,
                ],

                // Shared tab: also displayed in the exams-test bundle.
                'grade-sheet' => $gradeSheetTab,
            ],

            // =================================================================
            // BUNDLE 3: EXAMS & TESTS CONTROLLER
            // Demonstrates:
            //   - `refActions` OMITTED -> automatic reflection of action methods.
            //   - camelCase method actionGradeSheet() -> kebab-case action ID
            //     "grade-sheet" used in the explicit `actions` list.
            //   - `ref` fallback backed by auto-discovered refActions:
            //     actionResults() is automatically added as "results".
            //   - Leading-only icon (`exams`) beside shared both-icons (`grade-sheet`)
            //     and an icon-free tab (`results`).
            // =================================================================
            'exams-test' => [
                // NOTE: no 'refActions' key here.
                // The widget reflects this controller and harvests:
                //   index, view, create, update, delete,
                //   grade-sheet + gradeSheet (from actionGradeSheet),
                //   results (from actionResults).

                'exams' => [
                    'label'   => 'All Exams',
                    'url'     => ['/exams-test/index'],
                    // controller omitted -> widget controllerId fallback
                    'actions' => ['index', 'view', 'create', 'update', 'delete'],
                    'ref'     => 'ref=exams',
                    // Leading icon only (default spacing).
                    'icon'    => [
                        'leading' => [
                            'icon' => 'fas fa-clipboard-list',
                        ],
                    ],
                ],

                'grade-sheet' => $gradeSheetTab,

                'results' => [
                    'label' => 'Results (auto ref)',
                    // Direct visits should include ?ref=results
                    'url'   => ['/exams-test/results', 'ref' => 'results'],
                    // No `actions`: Pass 2 only.
                    // Works because actionResults() was auto-harvested into
                    // refActions and the current URL contains "ref=results".
                    'ref'   => 'ref=results',
                ],
            ],
        ];

        return $configs[$key] ?? [];
    }
}
