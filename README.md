# Yii2 Eltabs Dynamic Menu & Contextual State Tracker

`yii2-eltab-menu` is a decoupled layout extension for Yii2 that keeps contextual tab/sub-menu
highlight states in sync across complex workflows (CRUD create/view/update/delete, multi-action
tabs, cross-controller scopes and query-string deep links) without leaking state between tabs.

It combines a centralized menu registry with a **two-pass matching engine**:

1. **Pass 1 — direct match:** explicit `controllers` + `actions` matches win immediately.
2. **Pass 2 — `ref` fallback:** only when Pass 1 finds no active tab, `ref` tokens are scanned
   against the HTTP Referer and the current request URL for actions allowed by `refActions`.

---

## Key Features

- **Decoupled architecture:** keep tab configuration, routing links, visibility checks and
  tracking rules out of layout files in one registry class.
- **Two-pass matching engine:** explicit direct hits take precedence over string-sniffing
  fallbacks, with a single-active-tab lock during Pass 2.
- **State persistence fallback:** HTTP Referer + current URL scanning keeps the correct tab
  highlighted on refresh (F5), bookmarks and browser back/forward navigation.
- **Automatic action discovery:** when no explicit `refActions` whitelist is provided, the widget
  reflects the active controller's public `actionXxx()` methods and maps them to both
  kebab-case and camelCase identifiers.
- **Per-tab visibility pruning:** items with `'visible' => false` are removed before matching,
  allowing RBAC-style checks computed in the registry.
- **Legacy-safe implementation:** avoids modern-only syntax in the widget runtime, supporting
  PHP 5.6 through PHP 8.x.

---

## Installation

Install through Composer:

```bash
composer require isiikoivan/yii2-eltab-menu
```

Or add it to your `composer.json`:

```json
"isiikoivan/yii2-eltab-menu": "^1.0"
```

---

## Usage

### 1. Create the menu registry (`app\components\EltabsMenuRegistry.php`)

Group tab bundles under keys matching the target controller IDs (`Yii::$app->controller->id`).
The optional top-level `refActions` key is the Pass 2 action whitelist; every other key is a
tab item.

```php
<?php

namespace app\components;

use Yii;

class EltabsMenuRegistry
{
    /**
     * Return the tab bundle for the given controller ID.
     *
     * @param string $key Current controller ID (e.g. "student", "exams-test")
     * @return array
     */
    public static function getTabs($key)
    {
        $configs = [
            'student' => [
                // Optional Pass 2 whitelist of action IDs (kebab-case route IDs).
                // If this key is omitted, the widget auto-reflects public action methods.
                'refActions' => [
                    'index', 'view', 'create', 'update', 'delete',
                    'attendance', 'fees', 'report-card', 'archive',
                ],

                'roster' => [
                    'label'       => 'Student Roster',
                    'url'         => ['/student/index'],
                    'controllers' => ['student'], // optional; defaults to widget controllerId
                    'actions'     => ['index', 'view', 'create', 'update', 'delete'],
                    'ref'         => 'ref=students',
                    'visible'     => true,
                ],

                'attendance' => [
                    'label'       => 'Attendance Log',
                    'url'         => ['/student/attendance'],
                    'controllers' => ['student'],
                    'actions'     => ['attendance'],
                    'ref'         => 'ref=attendance',
                    // Compute visibility as a boolean before passing it in.
                    // Only strict `false` prunes the tab; closures are not executed.
                    'visible'     => Yii::$app->user->can('view-attendance'),
                ],

                'report-cards' => [
                    'label'       => 'Report Cards',
                    // URL carries the `ref` token so Pass 2 matches the current URL
                    'url'         => ['/student/report-card', 'ref' => 'report-cards'],
                    'controllers' => ['student'],
                    // No `actions` key: activated only by Pass 2 `ref` scanning
                    'ref'         => 'ref=report-cards',
                    'visible'     => true,
                ],
            ],

            // Controller ID for ExamsTestController is "exams-test".
            // Omit `refActions` here to let the widget auto-reflect action methods:
            // actionResults() -> "results", actionGradeSheet() -> "grade-sheet" + "gradeSheet".
            'exams-test' => [
                'exams' => [
                    'label'   => 'All Exams',
                    'url'     => ['/exams-test/index'],
                    'actions' => ['index', 'view', 'create', 'update', 'delete'],
                    'ref'     => 'ref=exams',
                ],

                'results' => [
                    'label' => 'Results',
                    'url'   => ['/exams-test/results', 'ref' => 'results'],
                    'ref'   => 'ref=results',
                ],
            ],
        ];

        return isset($configs[$key]) ? $configs[$key] : [];
    }
}
```

### 2. Render the widget in your layout (`views/layouts/main.php`)

```php
<?php
use Isiikoivan\Yii2EltabMenu\EltabMenuWidget;
use app\components\EltabsMenuRegistry;

$currentControllerId = Yii::$app->controller->id;
$dynamicTabs = EltabsMenuRegistry::getTabs($currentControllerId);
?>

<div class="col-9 container">
    <?php if (!empty($dynamicTabs)): ?>
        <div class="dynamic-tabs-navigation-frame">
            <?= EltabMenuWidget::widget([
                'controllerId' => $currentControllerId, // optional fallback scope
                'items'        => $dynamicTabs,
            ]) ?>
        </div>
    <?php endif; ?>

    <?= $content ?>
</div>
```

The widget renders:

```html
<ul class="sub-menu-location-tabs">
    <li class="clink_location active" id="tab-roster"><a href="...">Student Roster</a></li>
    ...
</ul>
```

It also injects its scoped tab CSS into the view automatically.

---

## Configuration Reference

### Tab item options

| Parameter | Type | Required | Description |
| --- | --- | --- | --- |
| `label` | `string` | **Yes** | Tab text, HTML-encoded in the rendered anchor. |
| `url` | `array\|string` | **Yes** | Passed directly to `yii\helpers\Url::to()`. |
| `controllers` | `array\|string` | No | Controller ID whitelist for Pass 1. If omitted, the widget compares against its `controllerId` property (which defaults to `Yii::$app->controller->id`). |
| `actions` | `array` | No | Action IDs that directly activate the tab in Pass 1 (when the controller also matches). Use kebab-case URL action IDs such as `create-class`, `report-card`, `grade-sheet`. |
| `ref` | `string` | No | Substring token scanned in Pass 2 against the HTTP Referer and current URL (e.g. `ref=students`). Only evaluated if the current action is allowed by `refActions`. |
| `visible` | `boolean` | No | Strict `false` removes the tab before matching. Any other value (`true`, `null`, `0`, `''`) renders it. Defaults to rendered. Closures are **not** evaluated by this version — compute RBAC checks in the registry. |

### Top-level `refActions`

- Placed inside the bundle array passed as the widget's `items`, alongside (not inside) tab items.
- Stripped before rendering, so it never becomes a tab.
- Must contain the current action ID for Pass 2 `ref` scanning to run.
- If omitted entirely, the widget reflects the active controller's public `actionXxx()` methods:
  - `actionFeedAnimals()` adds both `feed-animals` and `feedAnimals`.
  - Keys returned by `actions()` (external standalone actions) are also merged.

### Matching rules

**Pass 1 (direct match):**
- For each visible item, checks controller match and `in_array($currentAction, $item['actions'])`.
- `controllers` is matched against the **actual current controller ID**.
- Pass 1 does **not** stop after the first matching tab. Keep the `actions` lists of tabs sharing
  a controller disjoint, otherwise multiple tabs can become active.

**Pass 2 (`ref` fallback):**
- Runs only when Pass 1 activated **no** tab and the current action is in `refActions`.
- Iterates visible items in declaration order; an item needs a `ref` key.
- Matches when `ref` is a substring of the HTTP Referer **or** the current request URL.
- Stops at the first matching item (`break`), enforcing a single active tab.

**Other behaviors:**
- `active` is overwritten on every request — do not pass it in the configuration.
- Hidden (`visible === false`) items are pruned before matching and never become active.
- Empty `items` returns an empty string.
- Passing `controllerId` to the widget is optional; if omitted, `init()` uses
  `Yii::$app->controller->id`.

---

## Companion Demo Template

A complete runnable demo lives in [`demo/`](demo/README.md). It demonstrates every option above
with static session-backed CRUD data (no database required):

- **Module tabs:** School, Students, Exams & Tests plus tabbed site documentation pages.
- **Pass 1 direct CRUD tracking:** `index`, `view`, `create`, `update`, `delete`.
- **Pass 2 URL fallback:** report-card page linked with `?ref=report-cards`.
- **Pass 2 referrer fallback:** navigating from Report Cards to Archive keeps the tab active.
- **Auto-reflected `refActions`:** Results page under `exams-test`.
- **kebab-case action IDs:** `actionCreateClass()` → `create-class`, `actionGradeSheet()` → `grade-sheet`.
- **Multi-controller tab whitelist:** shared Grade Sheet tab definition.
- **Visibility pruning:** Admin/Guest toggle hides the Fees tab with strict `visible => false`.
- Every page includes an explanation card showing the live controller/action, URLs and how the
  active tab was resolved. The registry file is heavily commented as living documentation.

### Demo at a glance

| Module | Start URL | What it demonstrates |
| --- | --- | --- |
| Site | `/site/index` | Tabbed documentation pages |
| School | `/school/index` | `controllerId` fallback + kebab-case actions |
| Students | `/student/index` | Full CRUD tab tracking |
| Students (Pass 2) | `/student/report-card?ref=report-cards` | URL and referrer fallback |
| Exams | `/exams-test/index` | Auto-reflected `refActions` |
| Visibility | `/student/index` + Guest toggle | `visible => false` pruning |

### Run the demo

From the package repository root:

```bash
cd demo
composer install
php yii serve 127.0.0.1 --port 8081
```

Open <http://127.0.0.1:8081/>. Use `--port` (or `-p`) to choose another port, and bind to
`0.0.0.0` instead of `127.0.0.1` if you want to access it from other devices on your network.

For a click-by-click walkthrough, route map, troubleshooting, and Docker instructions, see
[`demo/README.md`](demo/README.md).

### Developing the widget locally

The demo requires the published `isiikoivan/yii2-eltab-menu` package from Packagist. To test local
changes to this repository, point the demo at your checkout with a Composer path repository.

In `demo/composer.json`, use a permissive version constraint and add the path repository:

```json
"require": {
    "isiikoivan/yii2-eltab-menu": "*"
},
"repositories": [
    { "type": "path", "url": "../", "options": { "symlink": true } },
    { "type": "composer", "url": "https://asset-packagist.org" }
]
```

Then refresh the demo's dependencies:

```bash
cd demo
composer update isiikoivan/yii2-eltab-menu
```

The `url` above assumes the demo is inside the package repository. If the demo is elsewhere,
change it to the path of your local package checkout.

---

## License

This project is open-source software released under the **MIT License**. See the accompanying
`LICENSE` file for full terms.
