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
 * SchoolController
 * ----------------
 * Demonstrates tabs configured WITHOUT a `controllers` key in the registry
 * (they fall back to the widget `controllerId`, i.e. the current controller)
 * and kebab-case action IDs for multi-word actions such as actionCreateClass().
 *
 * All records come from DemoDataStore (session-backed static data, no database).
 */
class SchoolController extends Controller
{
    /**
     * Static term calendar rows for the Terms page.
     */
    private const TERMS = [
        ['name' => 'Term 1', 'starts' => '2026-01-05', 'ends' => '2026-04-03', 'note' => 'Opening & midterm assessments'],
        ['name' => 'Term 2', 'starts' => '2026-04-20', 'ends' => '2026-08-07', 'note' => 'Science practicals & sports day'],
        ['name' => 'Term 3', 'starts' => '2026-08-24', 'ends' => '2026-11-27', 'note' => 'End-of-year examinations'],
    ];

    /**
     * SCHOOL INFO: direct Pass 1 match on action "index".
     * Tab has NO `controllers` key -> widget `controllerId` fallback is used.
     */
    public function actionIndex(): string
    {
        return $this->render('index', [
            'classes' => DemoDataStore::classes(),
            'students' => DemoDataStore::students(),
            'exams' => DemoDataStore::exams(),
        ]);
    }

    /**
     * CLASSES LIST: direct Pass 1 match on action "classes".
     */
    public function actionClasses(): string
    {
        $counts = [];
        foreach (DemoDataStore::students() as $student) {
            $classId = (int)$student['class_id'];
            $counts[$classId] = ($counts[$classId] ?? 0) + 1;
        }

        return $this->render('classes', [
            'classes' => DemoDataStore::classes(),
            'studentCounts' => $counts,
        ]);
    }

    /**
     * CREATE CLASS: method actionCreateClass() -> action ID "create-class".
     * The registry lists the kebab-case ID in `actions`.
     */
    public function actionCreateClass(): Response|string
    {
        $class = ['name' => '', 'teacher' => '', 'room' => '', 'capacity' => 40];
        $errors = [];

        if ($this->request->isPost) {
            $this->fillClassFromPost($class);
            $errors = $this->validateClass($class);

            if ($errors === []) {
                $classes = DemoDataStore::classes();
                $class['id'] = DemoDataStore::nextId($classes);
                $classes[] = $class;
                DemoDataStore::saveClasses($classes);

                Yii::$app->session->setFlash('success', 'Class "' . $class['name'] . '" was created.');
                return $this->redirect(['classes']);
            }
        }

        return $this->render('class-create', [
            'class' => $class,
            'errors' => $errors,
        ]);
    }

    /**
     * UPDATE CLASS: method actionUpdateClass() -> action ID "update-class".
     */
    public function actionUpdateClass(int $id): Response|string
    {
        $class = $this->findClass($id);
        $errors = [];

        if ($this->request->isPost) {
            $this->fillClassFromPost($class);
            $errors = $this->validateClass($class);

            if ($errors === []) {
                $classes = DemoDataStore::classes();
                foreach ($classes as $i => $row) {
                    if ((int)$row['id'] === $id) {
                        $classes[$i] = $class;
                        break;
                    }
                }
                DemoDataStore::saveClasses($classes);

                Yii::$app->session->setFlash('success', 'Class "' . $class['name'] . '" was updated.');
                return $this->redirect(['classes']);
            }
        }

        return $this->render('class-update', [
            'class' => $class,
            'errors' => $errors,
        ]);
    }

    /**
     * DELETE CLASS: method actionDeleteClass() -> action ID "delete-class".
     * Only removes the class row; students stay (their class name then shows "Unassigned").
     */
    public function actionDeleteClass(int $id): Response
    {
        if (!$this->request->isPost) {
            throw new BadRequestHttpException('Class deletion must be submitted with POST.');
        }

        $class = $this->findClass($id);
        $classes = DemoDataStore::classes();
        $classes = array_values(array_filter(
            $classes,
            static fn(array $row): bool => (int)$row['id'] !== $id,
        ));
        DemoDataStore::saveClasses($classes);

        Yii::$app->session->setFlash('success', 'Class "' . $class['name'] . '" was deleted.');

        return $this->redirect(['classes']);
    }

    /**
     * TERMS: simple static page matching tab action "terms".
     */
    public function actionTerms(): string
    {
        return $this->render('terms', [
            'terms' => self::TERMS,
        ]);
    }

    private function findClass(int $id): array
    {
        $class = DemoDataStore::findClass($id);
        if ($class === null) {
            throw new NotFoundHttpException("Class #{$id} was not found in the static demo data.");
        }

        return $class;
    }

    private function fillClassFromPost(array &$class): void
    {
        $post = $this->request->post('class', []);
        $class['name'] = trim((string)($post['name'] ?? ''));
        $class['teacher'] = trim((string)($post['teacher'] ?? ''));
        $class['room'] = trim((string)($post['room'] ?? ''));
        $class['capacity'] = (int)($post['capacity'] ?? 0);
    }

    /**
     * @return string[]
     */
    private function validateClass(array $class): array
    {
        $errors = [];

        if ($class['name'] === '') {
            $errors[] = 'Class name is required.';
        }
        if ($class['teacher'] === '') {
            $errors[] = 'Teacher name is required.';
        }
        if ($class['room'] === '') {
            $errors[] = 'Room is required.';
        }
        if ($class['capacity'] < 1) {
            $errors[] = 'Capacity must be at least 1.';
        }

        return $errors;
    }
}
