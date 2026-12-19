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
- `isiikoivan/yii2-eltab-menu` (installed through Composer)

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

## What you'll see

- **Sidebar modules:** Demo Home, School, Students, and Exams & Tests.
- **Tab bar:** the active tab is recalculated on every request and stays in sync through CRUD,
  refreshes, bookmarks, and cross-page navigation.
- **Context card:** each page shows `controller->id`, `controller->action->id`, the current URL,
  the HTTP referrer, and an explanation of the matching path that activated the tab.
- **Demo role card:** switches between Admin and Guest mode to demonstrate `visible => false`
  pruning of the Fees & Balances tab.
- **Reset button:** restores the seeded static CRUD records.

---

## Demo modules

| Module | URLs | What it demonstrates |
| --- | --- | --- |
| **Site** | `/site/index`, `/site/features`, `/site/integration` | SiteController pages routed through the same tab widget; documentation content lives in tabs too. |
| **School** | `/school/index`, `/school/classes`, `/school/terms` | Tabs using the `controllerId` fallback when `controllers` is omitted; kebab-case action IDs for `actionCreateClass()`, `actionUpdateClass()`, `actionDeleteClass()`. |
| **Students** | `/student/index` + CRUD, `/student/attendance`, `/student/fees` | Full static CRUD tab tracking; `visible => false` pruning via the sidebar Admin/Guest toggle. |
| **Students (Pass 2)** | `/student/report-card?ref=report-cards` → `/student/archive` | `ref` fallback matched from the current URL, then persisted via HTTP Referer while navigating. |
| **Exams & Tests** | `/exams-test/index` + CRUD, `/exams-test/grade-sheet`, `/exams-test/results?ref=results` | Omitted `refActions` triggers reflection auto-discovery; camelCase action method exposed as kebab-case route; shared multi-controller Grade Sheet tab. |

Additional controls in the sidebar:

- **Admin/Guest toggle** — flips the computed `visible` boolean for the Fees tab.
- **Reset static CRUD data** — clears session-stored demo records and restores the seed rows.

---

## 5-minute guided walkthrough

Follow these steps in order to see every matching mode.

### 1. Site tabs (direct Pass 1)

Open <http://127.0.0.1:8081/site/index>. The **Demo Home** tab is active.

Click **Feature Matrix** and then **Integration Guide**. The active tab follows each direct
`actions` match. These pages prove the widget is not limited to CRUD controllers.

### 2. School CRUD (controller fallback + kebab-case actions)

Open <http://127.0.0.1:8081/school/classes>. The **Classes & Rooms** tab is active.

Click **+ New class**, create a record, then edit or delete one. The same tab stays active because
the registry lists the kebab-case action IDs `create-class`, `update-class`, and `delete-class`.
The School bundle omits `controllers`, so the widget falls back to its `controllerId` value.

### 3. Student CRUD (direct Pass 1)

Open <http://127.0.0.1:8081/student/index>. The **Student Roster** tab is active.

Create a student, open the new record, edit it, and return to the roster. The roster tab stays
active through `index`, `view`, `create`, `update`, and `delete`.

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

### 6. Results (auto-reflected `refActions`)

Open <http://127.0.0.1:8081/exams-test/results?ref=results>. The **Results (auto ref)** tab is
active.

The `exams-test` bundle omits `refActions`, so the widget reflects `actionResults()` and
automatically harvests `results` into the Pass 2 whitelist. The URL token then activates the tab.

### 7. Grade Sheet (kebab-case + shared multi-controller tab)

Open <http://127.0.0.1:8081/exams-test/grade-sheet>. The **Grade Sheet** tab is active.

The method is `actionGradeSheet()`, but the route/action ID is `grade-sheet`. The same tab
definition is also present in the Student bundle with `controllers => ['student', 'exams-test']`,
demonstrating a multi-controller whitelist.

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
web/css/site.css           Demo shell, sidebar, cards and responsive styling
web/images/                Banner (small resized version used in the sidebar)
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

- `label`, `url`, `controllers`, `actions`, `ref`, `visible`
- Pass 1 direct matching vs Pass 2 `ref` fallback (current URL and Referer)
- explicit vs auto-reflected `refActions`
- kebab-case action IDs for camelCase methods
- strict boolean visibility pruning and the `controllerId` fallback

---

## Using the demo as a template

1. Install the package in your application:

   ```bash
   composer require isiikoivan/yii2-eltab-menu
   ```

2. Copy `components/EltabsMenuRegistry.php` and adapt the controller bundles and tab items.

3. Render the widget from your layout, as shown above.

4. Replace `DemoDataStore` with your real models or ActiveRecord queries. The widget only cares
   about controller IDs, action IDs, URLs, `ref` tokens, and visibility booleans.

5. Keep menu visibility and access control separate. Hiding a tab does not prevent a user from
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
