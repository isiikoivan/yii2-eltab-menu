# Eltabs Dynamic Menu — Demo Template

A runnable Yii2 demo application showcasing every feature of
[`isiikoivan/yii2-eltab-menu`](https://github.com/isiikoivan/yii2-eltab-menu) with static,
session-backed CRUD data. **No database is required.**

The template is intended as a usage and implementation guide: every configuration option is
commented in `components/EltabsMenuRegistry.php`, and every page includes a live context card
showing the current controller ID, action ID, request URL, referrer, and how the active tab was
resolved.

---

## Requirements

- PHP 8.2+
- Composer
- Yii2 (`yiisoft/yii2`)
- `isiikoivan/yii2-eltab-menu` (installed through Composer)

A database is **not** required — CRUD collections are seeded from `components/DemoDataStore.php`
and persisted in the PHP session.

---

## Run the demo

```bash
composer install
php yii serve 127.0.0.1 --port 8081
```

Open <http://127.0.0.1:8081/.

You can also serve the `web/` directory through Apache/Nginx using `web/.htaccess` (pretty URLs
are enabled in `config/web.php`).

### Session isolation for the built-in server

`config/web.php` stores sessions in `runtime/sessions-cli` when running under PHP's built-in
server (`PHP_SAPI === 'cli-server'`). This prevents `localhost` session cookies from colliding
with another local Apache/php-fpm app running as `www-data`, which would otherwise cause:

```
session_start(): Session data file is not created by your uid
```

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

## Project map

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

---

## Wiring the widget in your own app

The only integration needed in your layout is:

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
