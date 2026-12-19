<?php

declare(strict_types=1);

namespace app\controllers;

use app\components\DemoDataStore;
use Yii;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * StudentController
 * -----------------
 * Static CRUD module used to demonstrate EltabMenuWidget's active-tab tracking.
 *
 * Tab behaviour exercised here (see app\components\EltabsMenuRegistry):
 *  - index / view / create / update / delete : Pass 1 direct match on "Student Roster"
 *  - attendance                              : Pass 1 direct match on "Attendance"
 *  - fees                                    : Pass 1 direct match on "Fees & Balances"
 *                                              (tab hidden when Admin mode is OFF)
 *  - report-card                             : Pass 2 ref fallback through current URL
 *  - archive                                 : Pass 2 ref fallback through HTTP Referer
 *
 * All records come from DemoDataStore (session-backed static data, no database).
 */
class StudentController extends Controller
{
    public function actionIndex(): string
    {
        return $this->render('index', [
            'students' => DemoDataStore::students(),
            'classes' => $this->classesById(),
        ]);
    }

    public function actionView(int $id): string
    {
        $student = $this->findModel($id);

        return $this->render('view', [
            'student' => $student,
            'class' => DemoDataStore::findClass((int)$student['class_id']),
        ]);
    }

    /**
     * CREATE: static form handling, no database.
     * Direct Pass 1 action match: actions = [..., 'create', ...] in registry.
     */
    public function actionCreate(): Response|string
    {
        $student = [
            'name' => '',
            'admission_no' => '',
            'class_id' => 1,
            'email' => '',
            'status' => 'active',
            'attendance_present' => 0,
            'attendance_total' => 0,
            'fees_paid' => 0,
            'fees_total' => 50000,
        ];
        $errors = [];

        if ($this->request->isPost) {
            $this->fillFromPost($student);
            $errors = $this->validate($student);

            if ($errors === []) {
                $students = DemoDataStore::students();
                $student['id'] = DemoDataStore::nextId($students);
                $students[] = $student;
                DemoDataStore::saveStudents($students);

                Yii::$app->session->setFlash('success', 'Student "' . $student['name'] . '" was created (stored in session).');
                return $this->redirect(['view', 'id' => $student['id']]);
            }
        }

        return $this->render('create', [
            'student' => $student,
            'errors' => $errors,
            'classes' => DemoDataStore::classes(),
        ]);
    }

    /**
     * UPDATE: same static data layer, prefilled form.
     * Direct Pass 1 action match: actions = [..., 'update', ...].
     */
    public function actionUpdate(int $id): Response|string
    {
        $student = $this->findModel($id);
        $errors = [];

        if ($this->request->isPost) {
            $this->fillFromPost($student);
            $errors = $this->validate($student, $id);

            if ($errors === []) {
                $students = DemoDataStore::students();
                foreach ($students as $i => $row) {
                    if ((int)$row['id'] === $id) {
                        $students[$i] = $student;
                        break;
                    }
                }
                DemoDataStore::saveStudents($students);

                Yii::$app->session->setFlash('success', 'Student "' . $student['name'] . '" was updated.');
                return $this->redirect(['view', 'id' => $id]);
            }
        }

        return $this->render('update', [
            'student' => $student,
            'errors' => $errors,
            'classes' => DemoDataStore::classes(),
        ]);
    }

    /**
     * DELETE: POST-only mutation, then redirect back to the roster.
     * Direct Pass 1 action match: actions = [..., 'delete', ...].
     */
    public function actionDelete(int $id): Response
    {
        if (!$this->request->isPost) {
            throw new BadRequestHttpException('Student deletion must be submitted with POST.');
        }

        $student = $this->findModel($id);
        $students = DemoDataStore::students();
        $students = array_values(array_filter(
            $students,
            static fn(array $row): bool => (int)$row['id'] !== $id,
        ));
        DemoDataStore::saveStudents($students);

        Yii::$app->session->setFlash('success', 'Student "' . $student['name'] . '" was deleted. Use "Reset static data" in the sidebar to restore seeds.');

        return $this->redirect(['index']);
    }

    /**
     * ATTENDANCE: direct Pass 1 match on its own tab.
     */
    public function actionAttendance(): string
    {
        return $this->render('attendance', [
            'students' => DemoDataStore::students(),
            'classes' => $this->classesById(),
        ]);
    }

    /**
     * FEES: direct Pass 1 match on a tab whose `visible` is toggled from the sidebar.
     */
    public function actionFees(): string
    {
        return $this->render('fees', [
            'students' => DemoDataStore::students(),
            'isAdmin' => (bool)Yii::$app->session->get('demo_is_admin', true),
        ]);
    }

    /**
     * REPORT CARD: demonstrates Pass 2 `ref` scanning of the CURRENT URL.
     *
     * No tab lists "report-card" in its `actions`, so Pass 1 finds nothing.
     * Pass 2 runs because "report-card" is listed in the student bundle's
     * `refActions`; the Report Cards tab's `ref` token is "ref=report-cards",
     * which appears in this page's URL when opened through the tab or any
     * link that includes ['ref' => 'report-cards'].
     */
    public function actionReportCard(): string
    {
        return $this->render('report-card', [
            'rows' => DemoDataStore::reportCardRows(),
        ]);
    }

    /**
     * ARCHIVE: demonstrates Pass 2 `ref` scanning of the HTTP Referer.
     *
     * Arriving here from /student/report-card?ref=report-cards:
     *  - current action "archive" is listed in refActions
     *  - current URL has no "ref=report-cards" token
     *  - referrer DOES contain "ref=report-cards" -> Report Cards tab stays active
     */
    public function actionArchive(): string
    {
        return $this->render('archive', [
            'referrer' => Yii::$app->request->referrer,
            'currentUrl' => Yii::$app->request->url,
        ]);
    }

    private function findModel(int $id): array
    {
        $student = DemoDataStore::findStudent($id);
        if ($student === null) {
            throw new NotFoundHttpException("Student #{$id} was not found in the static demo data.");
        }

        return $student;
    }

    /**
     * @return array<int, array> classes indexed by id
     */
    private function classesById(): array
    {
        $map = [];
        foreach (DemoDataStore::classes() as $class) {
            $map[(int)$class['id']] = $class;
        }

        return $map;
    }

    private function fillFromPost(array &$student): void
    {
        $post = $this->request->post('student', []);
        $student['name'] = trim((string)($post['name'] ?? ''));
        $student['admission_no'] = trim((string)($post['admission_no'] ?? ''));
        $student['class_id'] = (int)($post['class_id'] ?? 0);
        $student['email'] = trim((string)($post['email'] ?? ''));
        $student['status'] = ($post['status'] ?? 'active') === 'suspended' ? 'suspended' : 'active';
    }

    /**
     * Minimal validation so the demo form feels like a real CRUD app.
     *
     * @return string[] error messages
     */
    private function validate(array $student, ?int $ignoreId = null): array
    {
        $errors = [];

        if ($student['name'] === '') {
            $errors[] = 'Name is required.';
        }

        if ($student['admission_no'] === '') {
            $errors[] = 'Admission number is required.';
        } else {
            foreach (DemoDataStore::students() as $existing) {
                if ((int)$existing['id'] === $ignoreId) {
                    continue;
                }
                if (strcasecmp((string)$existing['admission_no'], $student['admission_no']) === 0) {
                    $errors[] = 'Admission number "' . $student['admission_no'] . '" is already used by another student.';
                    break;
                }
            }
        }

        if (DemoDataStore::findClass((int)$student['class_id']) === null) {
            $errors[] = 'Please choose an existing class.';
        }

        if ($student['email'] !== '' && filter_var($student['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Email address is not valid.';
        }

        return $errors;
    }
}
