# Eltabs Dynamic Menu — Demo Template

A runnable Yii2 demo application showcasing every feature of
[`isiikoivan/yii2-eltab-menu`](https://github.com/isiikoivan/yii2-eltab-menu) with static,
session-backed CRUD data. **No database is required.**

The template is intended as a usage and implementation guide: every configuration option is
commented in `components/EltabsMenuRegistry.php`, and every page includes a live context card
showing the current controller ID, action ID, request URL, referrer, and how the active tab was
resolved.

---

## What this demo is

- A complete Yii2 application with School, Students, and Exams & Tests modules.
- A demonstration of **Pass 1 direct matching**, **Pass 2 `ref` fallback**, auto-reflected
  `refActions`, multi-controller tabs, and strict boolean visibility pruning.
- Optional **leading and trailing tab icons** (package **`1.1.0+`**): leading-only, trailing-only,
  and both positions — with and without inline styles — shown alongside icon-free tabs.
- A static CRUD playground: records are seeded from `components/DemoDataStore.php` and stored in
  the PHP session, so you can create, edit, and delete without configuring a database.
- A guided tour: every page explains which controller/action is running and why a tab is active.

This is a demo, not a production starter. Authentication, authorization, validation, and
persistence are intentionally minimal so the tab-tracking behaviour stays easy to observe.

---

## Requirements

- PHP 8.2+
- Composer
- Yii2 (`yiisoft/yii2`)
- `isiikoivan/yii2-eltab-menu` **`1.1.0+`** (installed through Composer; `^1.0` resolves to `1.1.0`
  once `1.1.0` is published — `1.0.0` renders the tabs normally but ignores `icon` keys)
- Internet access **in your browser** for the tab icons: the demo's `AppAsset` loads Font Awesome 6
  Free CSS from `cdnjs.cloudflare.com`. Without internet (or with a CDN blocker), all tabs and
  matching features still work — icon glyphs simply won't display.

A database is **not** required — CRUD collections are seeded from `components/DemoDataStore.php`
and persisted in the PHP session.

---

## Quick start

From the package repository root:

```bash
cd demo
composer install
php yii serve 127.0.0.1 --port 8081
```

Open <http://127.0.0.1:8081/>.

If you copied the `demo/` directory somewhere else, run the same commands from that directory.

> **Seeing icons on tabs?** Icon rendering requires package version **`1.1.0+`**. If you ran
> `composer install` from an older lock file that pins `1.0.0`, update it from inside `demo/`:
>
> ```bash
> composer update isiikoivan/yii2-eltab-menu
> ```
>
> To run the demo against unreleased source in this repository instead of Packagist, see
> [Testing local widget changes](#testing-local-widget-changes).

### Running on a different port

The port is controlled by Yii's `serve` command. Pass the host as the first argument and the port
with `--port` (or `-p`):

```bash
# Default 8080
php yii serve

# Explicit port 8081 (recommended for this demo)
php yii serve 127.0.0.1 --port 8081

# Any other free port, e.g. 9000
php yii serve 127.0.0.1 --port 9000
```

Then open the matching URL:

| Command | URL |
| --- | --- |
| `php yii serve` | <http://127.0.0.1:8080/> |
| `php yii serve 127.0.0.1 --port 8081` | <http://127.0.0.1:8081/> |
| `php yii serve 127.0.0.1 --port 9000` | <http://127.0.0.1:9000/> |

To expose the demo to other devices on your network, bind to `0.0.0.0` instead of `127.0.0.1`:

```bash
php yii serve 0.0.0.0 --port 8081
```

> **Tip:** Prefer `http://127.0.0.1:8081` over `http://localhost:8081` when another local
> Apache/php-fpm app is also served from `localhost` on port 80. Cookies are shared across ports
> for the same hostname, so using `127.0.0.1` avoids sending the port-80 `PHPSESSID` to this demo.

If you prefer to bypass the `yii serve` wrapper, the equivalent PHP built-in server command is:

```bash
php -S 127.0.0.1:8081 -t web
```

You can also serve the `web/` directory through Apache/Nginx using `web/.htaccess` (pretty URLs
are enabled in `config/web.php`).

### Stopping the server

Press `Ctrl+C` in the terminal running `php yii serve`.

### Session isolation for the built-in server

`config/web.php` stores sessions in `runtime/sessions-cli` when running under PHP's built-in
server (`PHP_SAPI === 'cli-server'`). This prevents `localhost` session cookies from colliding
with another local Apache/php-fpm app running as `www-data`, which would otherwise cause:

```
session_start(): Session data file is not created by your uid
```

### Testing local widget changes

The demo's `composer.json` requires the published `isiikoivan/yii2-eltab-menu` package from
Packagist. If you are changing the widget source in this repository, point the demo at your local
checkout with a Composer path repository.

In `demo/composer.json`, keep `"^1.0"` and add a path repository that maps your checkout to version
`1.1.0` and symlinks it:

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

Why `versions` is included: this demo's `composer.json` sets `"minimum-stability": "stable"`. On a
branch named `icons` or `feature/add-icons`, Composer would otherwise infer `dev-icons` and reject
it. Mapping the path package to `1.1.0` satisfies `^1.0` and keeps `src/` symlinked.

Verify the link resolves to your checkout:

```bash
readlink -f vendor/isiikoivan/yii2-eltab-menu
# Expected: path to the package repository root (containing src/)
```

The `url` above assumes the demo is inside the package repository. If the demo is elsewhere,
change it to the path of your local package checkout. To go back to the Packagist release afterward,
restore `demo/composer.json` and run `composer update isiikoivan/yii2-eltab-menu` (a plain
`composer install` also replaces symlinks from lock data).

---

## What you'll see

- **Sidebar modules:** Demo Home, School, Students, and Exams & Tests.
- **Tab bar:** the active tab is recalculated on every request and stays in sync through CRUD,
  refreshes, bookmarks, and cross-page navigation. Tabs show a mix of leading-only icons,
  trailing-only icons, both-position icons (with and without custom inline styles), and plain
  icon-free tabs.
- **Context card:** each page shows `controller->id`, `controller->action->id`, the current URL,
  the HTTP referrer, and an explanation of the matching path that activated the tab.
- **Demo role card:** switches between Admin and Guest mode to demonstrate `visible => false`
  pruning of the Fees & Balances tab.
- **Reset button:** restores the seeded static CRUD records.

---

## Demo modules

| Module | URLs | What it demonstrates |
| --- | --- | --- |
| **Site** | `/site/index`, `/site/features`, `/site/integration` | SiteController pages routed through the same tab widget; documentation content lives in tabs too; icon-free baseline tabs (no `<i>` tags). |
| **School** | `/school/index`, `/school/classes`, `/school/terms` | `controllerId` fallback when `controllers` is omitted; kebab-case action IDs for `actionCreateClass()`, `actionUpdateClass()`, `actionDeleteClass()`; leading-only, trailing-only, and both icons using default spacing (no inline `style`). |
| **Students** | `/student/index` + CRUD, `/student/attendance`, `/student/fees` | Full static CRUD tab tracking; `visible => false` pruning via the sidebar Admin/Guest toggle; leading-only, trailing-only, and both-icon tabs side by side with icon-free tabs. |
| **Students (Pass 2)** | `/student/report-card?ref=report-cards` → `/student/archive` | `ref` fallback matched from the current URL, then persisted via HTTP Referer while navigating. |
| **Exams & Tests** | `/exams-test/index` + CRUD, `/exams-test/grade-sheet`, `/exams-test/results?ref=results` | Omitted `refActions` triggers reflection auto-discovery; camelCase action method exposed as kebab-case route; leading-only, shared both-icons, and icon-free tabs together. |

Additional controls in the sidebar:

- **Admin/Guest toggle** — flips the computed `visible` boolean for the Fees tab.
- **Reset static CRUD data** — clears session-stored demo records and restores the seed rows.

---

## Tab icons in the demo (`1.1.0+`)

The widget renders icon `<i>` tags from your tab configuration, but **does not bundle an icon
library**. This demo loads Font Awesome 6.5.1 Free from cdnjs in `assets/AppAsset.php`:

```php
public $css = [
    'css/site.css',
    // Demo-only icon font (the widget itself does not bundle any icon library).
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
];
```

Every icon tab is declared in `components/EltabsMenuRegistry.php` using the optional `icon` key:

```php
'icon' => [
    'leading' => [
        'icon'  => 'fas fa-book',                       // required for that position: CSS classes
        'style' => 'margin-right:5px;color:blue',       // optional: inline CSS string
    ],
    'trailing' => [
        'icon' => 'fas fa-home',
    ],
],
```

### Which tabs use which icon style

| Bundle / Tab ID | Tab label | `icon` configuration | Rendered position / styling |
| --- | --- | --- | --- |
| `student` → `roster` | Student Roster | `leading.icon = 'fas fa-users'` | **Leading only** (`1 <i>`), default spacing, no `style` attribute |
| `student` → `attendance` | Attendance | `trailing.icon = 'fas fa-calendar-check'` | **Trailing only** (`1 <i>`), default spacing, no `style` attribute |
| `student` → `$gradeSheetTab` (shared) | Grade Sheet | `leading`: `fas fa-book` + `style: margin-right:5px;color:blue`; `trailing`: `fas fa-home` + `style: margin-left:5px;color:green` | **Both** (`2 <i>`), custom inline styles |
| `student` → `fees`, `report-cards` | Fees & Balances, Report Cards | `icon` omitted | **No icons** (`0 <i>`) |
| `school` → `overview` | School Info | `leading.icon = 'fas fa-school'` | **Leading only**, default spacing |
| `school` → `classes` | Classes & Rooms | `trailing.icon = 'fas fa-layer-group'` | **Trailing only**, default spacing |
| `school` → `terms` | Terms & Calendar | `leading.icon = 'fas fa-calendar-days'`, `trailing.icon = 'fas fa-clock'` | **Both**, default spacing (no inline `style`) |
| `exams-test` → `exams` | All Exams | `leading.icon = 'fas fa-clipboard-list'` | **Leading only**, default spacing |
| `exams-test` → `grade-sheet` | Grade Sheet | Shared `$gradeSheetTab` (see above) | **Both**, custom inline styles |
| `exams-test` → `results` | Results (auto ref) | `icon` omitted | **No icons** |
| `site` → `overview`, `features`, `integration` | Demo Home, Feature Matrix, Integration Guide | `icon` omitted | **No icons** — clean baseline |

Example rendered anchors (inside `<li class="clink_location ...">`):

```html
<!-- Leading only -->
<a href="/student/index"><i class="fas fa-users eltab-icon-leading" aria-hidden="true"></i>Student Roster</a>

<!-- Trailing only -->
<a href="/student/attendance">Attendance<i class="fas fa-calendar-check eltab-icon-trailing" aria-hidden="true"></i></a>

<!-- Both, with custom inline styles -->
<a href="/exams-test/grade-sheet"><i class="fas fa-book eltab-icon-leading" style="margin-right:5px;color:blue" aria-hidden="true"></i>Grade Sheet<i class="fas fa-home eltab-icon-trailing" style="margin-left:5px;color:green" aria-hidden="true"></i></a>

<!-- No icon -->
<a href="/site/index">Demo Home</a>
```

Behavior notes:

- Only non-empty `icon` classes produce an `<i>`; missing positions emit **no** markup at all.
- Default spacing comes from scoped widget CSS (`margin-right: 5px` on `.eltab-icon-leading`,
  `margin-left: 5px` on `.eltab-icon-trailing`). Inline `style` overrides that spacing and is omitted
  from HTML when not provided.
- Label text, icon classes, and inline styles are HTML-encoded; icons render with `aria-hidden="true"`.
- Inline colors (`color:blue`, `color:green` on Grade Sheet) intentionally demonstrate custom `style`
  and therefore override the active/hover link text color on that tab. Remove `color` from `style` if
  you want icon colors to follow the tab's active/hover text color.

---

## 5-minute guided walkthrough

Follow these steps in order to see every matching mode and icon variation.

### 1. Site tabs (direct Pass 1, icon-free baseline)

Open <http://127.0.0.1:8081/site/index>. The **Demo Home** tab is active.

Click **Feature Matrix** and then **Integration Guide**. The active tab follows each direct
`actions` match. These pages prove the widget is not limited to CRUD controllers. All three Site
tabs omit `icon` and render clean `<a>Label</a>` links with no `<i>` tags.

### 2. School CRUD (controller fallback, kebab-case actions, default-spacing icons)

Open <http://127.0.0.1:8081/school/index>. All three icon placements appear side by side with
default spacing (no inline `style` attributes):

- **School Info** — leading-only (`fas fa-school`), active on this page.
- **Classes & Rooms** — trailing-only (`fas fa-layer-group`).
- **Terms & Calendar** — both icons (`fas fa-calendar-days` + `fas fa-clock`).

Open <http://127.0.0.1:8081/school/classes>. The **Classes & Rooms** tab is active and keeps its
trailing icon. Click **+ New class**, create a record, then edit or delete one. The same tab stays
active because the registry lists the kebab-case action IDs `create-class`, `update-class`, and
`delete-class`. The School bundle omits `controllers`, so the widget falls back to its
`controllerId` value.

### 3. Student CRUD (direct Pass 1 + mixed icon showcase)

Open <http://127.0.0.1:8081/student/index>. The **Student Roster** tab is active with a leading
`fas fa-users` icon, sitting next to **Attendance** (trailing icon only), **Fees & Balances** and
**Report Cards (ref fallback)** (no icons), and **Grade Sheet** (both icons with colored inline
styles).

Create a student, open the new record, edit it, and return to the roster. The roster tab stays
active through `index`, `view`, `create`, `update`, and `delete`, and its leading icon stays in
place the whole time.

### 4. Report Cards (Pass 2 current-URL match)

Open <http://127.0.0.1:8081/student/report-card?ref=report-cards>. The
**Report Cards (ref fallback)** tab is active.

No tab lists `report-card` in its `actions`, so Pass 1 finds nothing. Pass 2 runs because the
student bundle whitelists `report-card` in `refActions`, and the current URL contains
`ref=report-cards`. Refresh the page or bookmark it — the tab stays active.

### 5. Archive (Pass 2 referrer match)

From the Report Cards page, click **Continue to Archive (referrer demo)**. The Archive URL is
`/student/archive` with **no** `ref` parameter, but the Report Cards tab remains active because
the HTTP Referer contains `ref=report-cards`.

### 6. Results (auto-reflected `refActions` + icon-free tab next to icon tabs)

Open <http://127.0.0.1:8081/exams-test/results?ref=results>. The **Results (auto ref)** tab is
active. Notice **Results** has no icons, while **All Exams** beside it has a leading icon
(`fas fa-clipboard-list`) and **Grade Sheet** has both icons.

The `exams-test` bundle omits `refActions`, so the widget reflects `actionResults()` and
automatically harvests `results` into the Pass 2 whitelist. The URL token then activates the tab.

### 7. Grade Sheet (kebab-case + shared multi-controller tab + both icons)

Open <http://127.0.0.1:8081/exams-test/grade-sheet>. The **Grade Sheet** tab is active with a blue
book icon before the label and a green home icon after it.

The method is `actionGradeSheet()`, but the route/action ID is `grade-sheet`. The same tab
definition (including its `icon` config) is also present in the Student bundle with
`controllers => ['student', 'exams-test']`, demonstrating a multi-controller whitelist.

### 8. Visibility pruning

Open <http://127.0.0.1:8081/student/index> and click **Switch to Guest mode** in the sidebar. The
**Fees & Balances** tab disappears because its `visible` flag is now strict `false`. Switch back
to Admin mode and it reappears.

Directly opening `/student/fees` in Guest mode still renders the page — menu visibility is not
access control. Use real RBAC checks in the controller for that.

### 9. Reset the data

Click **Reset static CRUD data** in the sidebar to clear the session records and restore the seed
rows.

---

## Feature verification checklist

| Capability | Open | Expected active tab | Matching mechanism |
| --- | --- | --- | --- |
| CRUD tracking | `/student/index` → create/view/update/delete | Student Roster | Pass 1 direct `actions` |
| `controllerId` fallback | `/school/index` | School Info | `controllers` omitted |
| kebab-case action IDs | `/school/classes` → create/update/delete | Classes & Rooms | Pass 1 with `create-class`, `update-class`, `delete-class` |
| Multi-controller whitelist | `/exams-test/grade-sheet` and `/student/index` | Grade Sheet appears in both bundles | Shared `controllers` array |
| Explicit `refActions` + URL token | `/student/report-card?ref=report-cards` | Report Cards (ref fallback) | Pass 2 current URL |
| Referrer fallback | Report Cards → Archive | Report Cards (ref fallback) | Pass 2 HTTP Referer |
| Auto-reflected `refActions` | `/exams-test/results?ref=results` | Results (auto ref) | Reflection + Pass 2 URL |
| Visibility pruning | `/student/index` + Guest mode | Fees & Balances hidden | `visible => false` |
| Site pages in tabs | `/site/index`, `/site/features`, `/site/integration` | Matching site tab | Pass 1 direct `actions` |
| Leading-only icon | `/student/index` (`Roster`), `/school/index` (`School Info`), `/exams-test/index` (`All Exams`) | Icon `<i>` immediately before label, no `style` attribute | `icon.leading` |
| Trailing-only icon | `/student/attendance` (`Attendance`), `/school/classes` (`Classes & Rooms`) | Icon `<i>` immediately after label, no `style` attribute | `icon.trailing` |
| Both icons, default spacing | `/school/terms` (`Terms & Calendar`) | One `<i>` before and one `<i>` after label, 5px CSS margin, no `style` | `icon.leading` + `icon.trailing` (no `style`) |
| Both icons, inline styles | `/exams-test/grade-sheet` (`Grade Sheet`) | `<i>` tags with `style="margin-right:5px;color:blue"` and `style="margin-left:5px;color:green"` | `icon.*.style` overrides |
| Icon-free backward-compatible markup | `/site/index`, `/student/fees`, `/exams-test/results?ref=results` | Anchors contain only label text (zero `<i>` tags) | `icon` omitted |
| Static CRUD data | Any CRUD page + Reset button | — | Session-backed `DemoDataStore` |

---

## Route map

| URL | Controller::action | Expected active tab | Why |
| --- | --- | --- | --- |
| `/site/index` | `SiteController::actionIndex` | Demo Home | Pass 1 `actions => ['index']` |
| `/site/features` | `SiteController::actionFeatures` | Feature Matrix | Pass 1 `actions => ['features']` |
| `/site/integration` | `SiteController::actionIntegration` | Integration Guide | Pass 1 `actions => ['integration']` |
| `/school/index` | `SchoolController::actionIndex` | School Info | Pass 1 + `controllerId` fallback |
| `/school/classes` | `SchoolController::actionClasses` | Classes & Rooms | Pass 1 `actions => ['classes']` |
| `/school/create-class` | `SchoolController::actionCreateClass` | Classes & Rooms | Pass 1 kebab-case `create-class` |
| `/school/update-class?id=1` | `SchoolController::actionUpdateClass` | Classes & Rooms | Pass 1 kebab-case `update-class` |
| `/school/delete-class?id=1` | `SchoolController::actionDeleteClass` | Classes & Rooms | POST only; kebab-case `delete-class` |
| `/school/terms` | `SchoolController::actionTerms` | Terms & Calendar | Pass 1 `actions => ['terms']` |
| `/student/index` | `StudentController::actionIndex` | Student Roster | Pass 1 direct |
| `/student/view?id=1` | `StudentController::actionView` | Student Roster | Pass 1 direct |
| `/student/create` | `StudentController::actionCreate` | Student Roster | Pass 1 direct |
| `/student/update?id=1` | `StudentController::actionUpdate` | Student Roster | Pass 1 direct |
| `/student/delete?id=1` | `StudentController::actionDelete` | Student Roster | POST only; Pass 1 direct |
| `/student/attendance` | `StudentController::actionAttendance` | Attendance | Pass 1 direct |
| `/student/fees` | `StudentController::actionFees` | Fees & Balances | Pass 1 direct; hidden in Guest mode |
| `/student/report-card?ref=report-cards` | `StudentController::actionReportCard` | Report Cards (ref fallback) | Pass 2 current URL |
| `/student/archive` | `StudentController::actionArchive` | Report Cards (ref fallback) | Pass 2 HTTP Referer |
| `/exams-test/index` | `ExamsTestController::actionIndex` | All Exams | Pass 1 direct + `controllerId` fallback |
| `/exams-test/view?id=1` | `ExamsTestController::actionView` | All Exams | Pass 1 direct |
| `/exams-test/create` | `ExamsTestController::actionCreate` | All Exams | Pass 1 direct |
| `/exams-test/update?id=1` | `ExamsTestController::actionUpdate` | All Exams | Pass 1 direct |
| `/exams-test/delete?id=1` | `ExamsTestController::actionDelete` | All Exams | POST only; Pass 1 direct |
| `/exams-test/grade-sheet` | `ExamsTestController::actionGradeSheet` | Grade Sheet | Pass 1 kebab-case `grade-sheet` |
| `/exams-test/results?ref=results` | `ExamsTestController::actionResults` | Results (auto ref) | Reflection + Pass 2 current URL |

---

## How the demo is wired

```
components/
  EltabsMenuRegistry.php   Fully commented tab configuration reference for the current widget version
  DemoDataStore.php        Session-backed static CRUD data provider (school classes, students, exams)

controllers/
  SiteController.php       Demo home, feature matrix, integration guide, role/reset controls
  SchoolController.php     School overview, classes CRUD, terms calendar
  StudentController.php    Student CRUD, attendance, fees, report-card, archive
  ExamsTestController.php  Exams CRUD, grade sheet, results

views/
  layouts/main.php         Widget integration in the layout
  layouts/_sidebar.php     Demo navigation and role controls
  shared/_context.php      Per-page inspector: controller/action/URL/referrer + demo note
  site/                    Tabbed documentation pages
  school/, student/, exams-test/   CRUD and demo pages

config/web.php             Pretty URLs + cli-server session isolation
assets/AppAsset.php        Demo asset bundle — loads site CSS and Font Awesome 6.5.1 from CDN
web/css/site.css           Demo shell, sidebar, cards and responsive styling
web/images/                Banner (small resized version used in the sidebar)
tests/Unit/widgets/EltabMenuIconTest.php   Unit tests for icon variations and 1.0 markup compatibility
```

The layout asks the registry for the current controller's bundle and passes it to the widget:

```php
use app\components\EltabsMenuRegistry;
use Isiikoivan\Yii2EltabMenu\EltabMenuWidget;

$tabs = EltabsMenuRegistry::getTabs(Yii::$app->controller->id);

echo EltabMenuWidget::widget([
    'controllerId' => Yii::$app->controller->id, // optional fallback scope
    'items'        => $tabs,
]);
```

Read `components/EltabsMenuRegistry.php` for the full commented reference covering:

- `label`, `url`, `controllers`, `actions`, `ref`, `visible`, `icon` (`leading` / `trailing` with `icon` and `style`)
- Pass 1 direct matching vs Pass 2 `ref` fallback (current URL and Referer)
- explicit vs auto-reflected `refActions`
- kebab-case action IDs for camelCase methods
- strict boolean visibility pruning and the `controllerId` fallback

---

## Running tests

The widget's icon rendering and non-icon backward compatibility are tested in
`tests/Unit/widgets/EltabMenuIconTest.php` (7 tests, 21 assertions). It resolves the view file from
the **autoloaded `EltabMenuWidget` class**, so it also catches an outdated `1.0.0` package copy in
`vendor/`.

From the `demo/` directory, run either Codeception or PHPUnit directly:

```bash
# Option A — Codeception (build actor classes once on a fresh install):
./vendor/bin/codecept build
./vendor/bin/codecept run Unit tests/Unit/widgets/EltabMenuIconTest.php

# Option B — PHPUnit directly (no Codeception actor build needed):
./vendor/bin/phpunit --no-configuration --bootstrap tests/_bootstrap.php \
    tests/Unit/widgets/EltabMenuIconTest.php
```

Expected result: `OK (7 tests, 21 assertions)`.

---

## Using the demo as a template

1. Install the package in your application (`1.1.0+` if you want tab icons):

   ```bash
   composer require isiikoivan/yii2-eltab-menu
   ```

   To explicitly require icon support in `composer.json`, use `"isiikoivan/yii2-eltab-menu": "^1.1"`.

2. Copy `components/EltabsMenuRegistry.php` and adapt the controller bundles and tab items.
   Keep, adjust, or remove the `'icon'` keys per tab.

3. Render the widget from your layout, as shown above.

4. **If you use `icon`:** load an icon library CSS in your own application's asset bundle
   (for example copy the Font Awesome CDN entry from this demo's `assets/AppAsset.php` into your
   app's `AppAsset::$css`, or bundle Bootstrap Icons). The widget itself bundles **no** icon
   library — without icon CSS, `<i>` tags render but no glyphs appear. If you don't use icons,
   you can omit `assets/AppAsset.php`'s CDN entry and ignore `icon` entirely.

5. Replace `DemoDataStore` with your real models or ActiveRecord queries. The widget only cares
   about controller IDs, action IDs, URLs, `ref` tokens, and visibility booleans.

6. Keep menu visibility and access control separate. Hiding a tab does not prevent a user from
   opening its URL directly.

---

## Troubleshooting

### `Address already in use`

Choose another port:

```bash
php yii serve 127.0.0.1 --port 8082
```

To find the process using a port on Linux/macOS:

```bash
lsof -i :8081
# or
ss -ltnp | grep 8081
```

### 404 on pretty URLs

Use `php yii serve` (it routes requests through `web/index.php`), or enable URL rewriting for
Apache/Nginx. For Apache, confirm that `mod_rewrite` is enabled and that `web/.htaccess` is being
read. Pretty URLs are enabled in `config/web.php`.

### `session_start(): Session data file is not created by your uid`

Open the demo through `http://127.0.0.1:8081` rather than `http://localhost:8081` when another
local app is served from `localhost` on port 80. The built-in server also stores sessions in
`runtime/sessions-cli` (see `config/web.php`).

If you serve the demo through Apache/php-fpm, make sure `runtime/` is writable by the web-server
user and clear any stale session files owned by another user.

### `vendor/autoload.php` is missing

Install dependencies from the demo directory:

```bash
cd demo
composer install
```

### `Class "Isiikoivan\Yii2EltabMenu\..." not found`

Run:

```bash
composer dump-autoload
```

If you are testing a local checkout, configure the Composer path repository described in
[Testing local widget changes](#testing-local-widget-changes).

### Assets or styles do not load

Make sure `web/assets/` and `runtime/` are writable by the user running PHP:

```bash
chmod -R ug+rwX runtime web/assets
```

### Tabs render, but `icon` config produces no `<i>` tags

Your demo is still running package **`1.0.0`**, which ignores `icon`. This happens when
`demo/composer.lock` pins `1.0.0`, or when `demo/vendor/isiikoivan/yii2-eltab-menu` is a copied
`1.0.0` install instead of your local checkout.

Check what is installed and where the class loads from:

```bash
composer show isiikoivan/yii2-eltab-menu | grep -E 'versions|source'
readlink -f vendor/isiikoivan/yii2-eltab-menu
```

Fix by either updating from Packagist (after `1.1.0` is released) or linking your local checkout
via [Testing local widget changes](#testing-local-widget-changes), then refresh the page (icons are
server-rendered HTML and widget CSS is registered inline, so `web/assets/` caching is not involved).
Running `tests/Unit/widgets/EltabMenuIconTest.php` also verifies this — it fails immediately if
`vendor` still autoloads the `1.0.0` view.

### `<i>` icon tags are in the HTML, but glyphs don't show

The widget emitted the icon markup correctly; only the icon font CSS is missing.

1. Open DevTools → Elements and confirm `<i class="fas fa-book ...">` is present.
2. Open DevTools → Network and check whether
   `https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css` and
   `../webfonts/fa-solid-900.woff2` loaded (HTTP 200). Disable ad/privacy blockers for
   `cdnjs.cloudflare.com` or test with internet access.
3. Confirm the icon classes match Font Awesome **5/6 solid** (`fas fa-...`), not Font Awesome 4
   (`fa fa-...`) or Bootstrap Icons (`bi bi-...`). If you switch libraries, load that library's CSS
   in `assets/AppAsset.php` and update the `icon` class strings in `EltabsMenuRegistry.php`.

### Demo data looks wrong

Use **Reset static CRUD data** in the sidebar. The records live in the PHP session, so a new
browser session also starts from the seed data.

### Still stuck

Check `runtime/logs/app.log` for the latest error, and open `/site/index` to confirm the app
itself is running.

---

## Docker

The demo includes a `docker-compose.yml` that exposes the application on port `8000`:

```bash
docker compose up -d
```

If `vendor/` is not present in the mounted directory, install dependencies inside the container:

```bash
docker compose exec php composer install
```

Then open <http://localhost:8000/>.

Inside Docker the icons still require browser internet access to reach the Font Awesome CDN, and
the container's `vendor/` must contain `isiikoivan/yii2-eltab-menu` `1.1.0+` (if the container has
an older lock file, run `docker compose exec php composer update isiikoivan/yii2-eltab-menu`).

Stop the containers with:

```bash
docker compose down
```

---

## Links

- Package repository: <https://github.com/isiikoivan/yii2-eltab-menu>
- Packagist: <https://packagist.org/packages/isiikoivan/yii2-eltab-menu>
- Root README: [`../README.md`](../README.md)
- Widget configuration reference: [`components/EltabsMenuRegistry.php`](components/EltabsMenuRegistry.php)
