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
- **Optional leading/trailing tab icons (1.1.0+):** render icon-font classes (Font Awesome,
  Bootstrap Icons, etc.) before and/or after a tab label, with optional inline styles.
  Tabs without `icon` render the same markup as `1.0.0`.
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

`^1.0` covers `>=1.0.0 <2.0.0`, so running `composer update isiikoivan/yii2-eltab-menu` upgrades
`1.0.0` installs to `1.1.0` (which adds tab icons) automatically. Use `"^1.1"` in your constraint
if you want to require icon support explicitly.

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
                    // Optional (1.1.0+): requires an icon font CSS loaded by your app.
                    'icon'        => ['leading' => ['icon' => 'fas fa-users']],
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

The widget renders (showing the `roster` leading icon from step 1 on an active request):

```html
<ul class="sub-menu-location-tabs">
    <li class="clink_location active" id="tab-roster"><a href="/student/index"><i class="fas fa-users eltab-icon-leading" aria-hidden="true"></i>Student Roster</a></li>
    <li class="clink_location" id="tab-attendance"><a href="/student/attendance">Attendance Log</a></li>
    ...
</ul>
```

It also injects its scoped tab CSS into the view automatically (including the default `5px` icon
spacing rules used when an icon has no inline `style`).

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
| `icon` | `array` | No | **(1.1.0+)** Optional leading/trailing icons. Keys `leading` and/or `trailing`, each an array with `'icon'` (string of CSS classes, e.g. `'fas fa-book'`) and optional `'style'` (inline CSS string). Only non-empty icon classes render an `<i>` element. |

### Top-level `refActions`

- Placed inside the bundle array passed as the widget's `items`, alongside (not inside) tab items.
- Stripped before rendering, so it never becomes a tab.
- Must contain the current action ID for Pass 2 `ref` scanning to run.
- If omitted entirely, the widget reflects the active controller's public `actionXxx()` methods:
  - `actionFeedAnimals()` adds both `feed-animals` and `feedAnimals`.
  - Keys returned by `actions()` (external standalone actions) are also merged.

### Tab icons (`1.1.0+`)

Add an optional `icon` key to any tab item to render a leading icon, a trailing icon, or both.
The `icon` option structure is:

| Key | Type | Required | Description |
| --- | --- | --- | --- |
| `icon.leading` | `array` | No | Leading icon config, rendered before the label. Omit or leave empty for no leading icon. |
| `icon.trailing` | `array` | No | Trailing icon config, rendered after the label. Omit or leave empty for no trailing icon. |
| `icon.*.icon` | `string` | **Yes (for that position)** | CSS classes of the icon, e.g. `'fas fa-book'` (Font Awesome 5/6) or `'bi bi-book'` (Bootstrap Icons). If empty, no `<i>` is rendered for that position. |
| `icon.*.style` | `string` | No | Inline CSS string applied to that `<i>` (e.g. `'margin-right:5px;color:blue'`). Omitted entirely from HTML when empty. |

All supported combinations (taken from the demo's `EltabsMenuRegistry`):

```php
// 1. Leading icon only — uses default spacing (no inline style attribute)
'icon' => [
    'leading' => ['icon' => 'fas fa-users'],
],

// 2. Trailing icon only — uses default spacing
'icon' => [
    'trailing' => ['icon' => 'fas fa-calendar-check'],
],

// 3. Both positions — default spacing (no inline `style`)
'icon' => [
    'leading'  => ['icon' => 'fas fa-calendar-days'],
    'trailing' => ['icon' => 'fas fa-clock'],
],

// 4. Both positions — with custom inline `style` (overrides default margin)
'icon' => [
    'leading' => [
        'icon'  => 'fas fa-book',
        'style' => 'margin-right:5px;color:blue',
    ],
    'trailing' => [
        'icon'  => 'fas fa-home',
        'style' => 'margin-left:5px;color:green',
    ],
],
```

Rendered markup inside each tab's `<a>` (label, class attributes, and styles are HTML-encoded):

```html
<!-- Leading only -->
<a href="..."><i class="fas fa-users eltab-icon-leading" aria-hidden="true"></i>Student Roster</a>

<!-- Trailing only -->
<a href="...">Attendance<i class="fas fa-calendar-check eltab-icon-trailing" aria-hidden="true"></i></a>

<!-- Both, with custom inline styles -->
<a href="..."><i class="fas fa-book eltab-icon-leading" style="margin-right:5px;color:blue" aria-hidden="true"></i>Grade Sheet<i class="fas fa-home eltab-icon-trailing" style="margin-left:5px;color:green" aria-hidden="true"></i></a>

<!-- No icon (default for tabs without `icon`) -->
<a href="...">Fees &amp; Balances</a>
```

Loading the icon library in your host app (example with Font Awesome 6 CDN in `AppAsset`):

```php
class AppAsset extends \yii\web\AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/site.css',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
    ];
}
```

Notes:

- **Icon CSS is not bundled by the widget.** Load your icon library in your host application
  (e.g. Font Awesome 6 CSS via CDN or asset bundle, Bootstrap Icons CSS, etc.). The classes you
  pass in `'icon'` must match the icon library you load (`fas ...` for Font Awesome 5/6 solid icons).
- Only non-empty `'icon'` classes render an `<i>` tag. When `icon` is omitted (or a position is
  omitted/empty), no `<i>` is emitted for that position, so existing `1.0` configurations render
  the same anchor markup as before.
- Default spacing is provided by scoped widget CSS (`margin-right: 5px` on `.eltab-icon-leading`
  and `margin-left: 5px` on `.eltab-icon-trailing`). Inline `'style'` values override that default.
- Rendered icons get `aria-hidden="true"` so screen readers skip decorative glyphs.
- Supply `'style'` only from trusted configuration (not end-user input): HTML encoding protects
  the attribute boundary, but does not sanitize CSS rules. Inline styles also take precedence over
  the widget's active/hover text colors.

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
- **Icon variations (1.1.0+):** leading-only, trailing-only, and both positions — with and without
  inline `style` — alongside icon-free tabs (best seen side by side in the Students and School bundles).
  Font Awesome 6 CSS is loaded from CDN in the demo's `AppAsset`.
- **Visibility pruning:** Admin/Guest toggle hides the Fees tab with strict `visible => false`.
- Every page includes an explanation card showing the live controller/action, URLs and how the
  active tab was resolved. The registry file is heavily commented as living documentation.

### Demo at a glance

| Module | Start URL | What it demonstrates |
| --- | --- | --- |
| Site | `/site/index` | Tabbed documentation pages; icon-free baseline tabs (no `<i>` tags) |
| School | `/school/index` | `controllerId` fallback + kebab-case actions + leading-only, trailing-only, and both icons with default spacing (no inline `style`) |
| Students | `/student/index` | Full CRUD tab tracking + side-by-side icon showcase: leading-only (`Roster`), trailing-only (`Attendance`), both with inline styles (`Grade Sheet`), and icon-free tabs (`Fees`, `Report Cards`) |
| Students (Pass 2) | `/student/report-card?ref=report-cards` | URL and referrer fallback |
| Exams | `/exams-test/index` | Auto-reflected `refActions` + leading-only (`All Exams`) vs both-icons (`Grade Sheet`) vs icon-free (`Results`) |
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

> **Icon tabs in the demo:** icons render only when the installed package is **`1.1.0+`** and the
> browser can reach the **Font Awesome 6 CDN** (`cdnjs.cloudflare.com`) configured in `AppAsset`.
> If an existing `demo/composer.lock` still locks `1.0.0`, run
> `composer update isiikoivan/yii2-eltab-menu` inside `demo/` (or point the demo at your local
> checkout as shown below). Tabs work without internet, but icon glyphs will not appear until
> the icon CSS loads.

For a click-by-click walkthrough, route map, troubleshooting, and Docker instructions, see
[`demo/README.md`](demo/README.md).

### Developing the widget locally

The demo's `composer.json` requires the published `isiikoivan/yii2-eltab-menu` package from
Packagist by default. To test local (unreleased) changes in this repository, point the demo at
your checkout with a Composer path repository.

In `demo/composer.json`, add a path repository mapping the checkout to a `1.1.0` version:

```json
"require": {
    "isiikoivan/yii2-eltab-menu": "^1.0"
},
"repositories": [
    {
        "type": "path",
        "url": "../",
        "options": {
            "symlink": true,
            "versions": {
                "isiikoivan/yii2-eltab-menu": "1.1.0"
            }
        }
    },
    { "type": "composer", "url": "https://asset-packagist.org" }
]
```

Then refresh the demo's dependency:

```bash
cd demo
composer update isiikoivan/yii2-eltab-menu
```

Why the `versions` option is needed: `demo/composer.json` uses `"minimum-stability": "stable"`,
and on a branch like `icons` or `feature/add-icons` Composer infers a dev version such as
`dev-icons`, which would fail the stability/version constraint. Pinning `"versions"` to `1.1.0`
satisfies `"^1.0"` cleanly and keeps `"symlink": true` live-linked to `src/`.

The `url` above assumes the demo is inside the package repository. If the demo is elsewhere,
change it to the path of your local package checkout. Restore `demo/composer.json` when you are
done if you only changed it for local testing (running `composer install` then reinstalls from
Packagist).

### Running the widget icon tests

Icon rendering and `1.0` markup backward-compatibility are covered by
`demo/tests/Unit/widgets/EltabMenuIconTest.php`. Run it from `demo/` with either Codeception or
PHPUnit directly:

```bash
cd demo

# Via Codeception (build actor classes once first):
./vendor/bin/codecept build
./vendor/bin/codecept run Unit tests/Unit/widgets/EltabMenuIconTest.php

# Or directly with PHPUnit (no Codeception bootstrap):
./vendor/bin/phpunit --no-configuration --bootstrap tests/_bootstrap.php \
    tests/Unit/widgets/EltabMenuIconTest.php
```

Expected result: `OK (7 tests, 21 assertions)`. The test resolves `el-tab-menu.php` from the
directory of the **autoloaded `EltabMenuWidget` class**, so it immediately fails if `demo/vendor`
is still running an older package copy without icon support.

---

## License

This project is open-source software released under the **MIT License**. See the accompanying
`LICENSE` file for full terms.
