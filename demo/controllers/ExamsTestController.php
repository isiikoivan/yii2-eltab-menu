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
 * ExamsTestController
 * -------------------
 * Demonstrates:
 *  - reflection-based refActions (registry omits the top-level `refActions` key)
 *  - camelCase action method actionGradeSheet() exposed as route "grade-sheet"
 *  - Pass 2 ref matching backed by an auto-discovered action (results)
 *  - static CRUD for exams
 *
 * Controller ID is "exams-test" (Yii converts camelCase controller names to kebab-case).
 */
class ExamsTestController extends Controller
{
    /**
     * EXAMS LIST: direct Pass 1 match on action "index".
     */
    public function actionIndex(): string
    {
        return $this->render('index', [
            'exams' => DemoDataStore::exams(),
            'classes' => $this->classesById(),
        ]);
    }

    /**
     * VIEW EXAM: direct Pass 1 match on action "view".
     */
    public function actionView(int $id): string
    {
        $exam = $this->findModel($id);

        return $this->render('view', [
            'exam' => $exam,
            'class' => DemoDataStore::findClass((int)$exam['class_id']),
        ]);
    }

    /**
     * CREATE EXAM: direct Pass 1 match on action "create".
     */
    public function actionCreate(): Response|string
    {
        $exam = [
            'title' => '',
            'subject' => '',
            'class_id' => 1,
            'exam_date' => date('Y-m-d'),
            'max_score' => 100,
        ];
        $errors = [];

        if ($this->request->isPost) {
            $this->fillFromPost($exam);
            $errors = $this->validate($exam);

            if ($errors === []) {
                $exams = DemoDataStore::exams();
                $exam['id'] = DemoDataStore::nextId($exams);
                $exams[] = $exam;
                DemoDataStore::saveExams($exams);

                Yii::$app->session->setFlash('success', 'Exam "' . $exam['title'] . '" was created.');
//                return $this->redirect(['view', 'id' => $exam['id']]);
                return $this->redirect(['index']);
            }
        }

        return $this->render('create', [
            'exam' => $exam,
            'errors' => $errors,
            'classes' => DemoDataStore::classes(),
        ]);
    }

    /**
     * UPDATE EXAM: direct Pass 1 match on action "update".
     */
    public function actionUpdate(int $id): Response|string
    {
        $exam = $this->findModel($id);
        $errors = [];

        if ($this->request->isPost) {
            $this->fillFromPost($exam);
            $errors = $this->validate($exam);

            if ($errors === []) {
                $exams = DemoDataStore::exams();
                foreach ($exams as $i => $row) {
                    if ((int)$row['id'] === $id) {
                        $exams[$i] = $exam;
                        break;
                    }
                }
                DemoDataStore::saveExams($exams);

                Yii::$app->session->setFlash('success', 'Exam "' . $exam['title'] . '" was updated.');
//                return $this->redirect(['view', 'id' => $id]);
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
            'exam' => $exam,
            'errors' => $errors,
            'classes' => DemoDataStore::classes(),
        ]);
    }

    /**
     * DELETE EXAM: direct Pass 1 match on action "delete".
     */
    public function actionDelete(int $id): Response
    {
        if (!$this->request->isPost) {
            throw new BadRequestHttpException('Exam deletion must be submitted with POST.');
        }

        $exam = $this->findModel($id);
        $exams = DemoDataStore::exams();
        $exams = array_values(array_filter(
            $exams,
            static fn(array $row): bool => (int)$row['id'] !== $id,
        ));
        DemoDataStore::saveExams($exams);

        Yii::$app->session->setFlash('success', 'Exam "' . $exam['title'] . '" was deleted.');

        return $this->redirect(['index']);
    }

    /**
     * GRADE SHEET: method actionGradeSheet() has route/action ID "grade-sheet".
     *
     * The registry lists "grade-sheet" in this tab's `actions` (Pass 1 direct
     * match). Because the exams-test bundle OMITS top-level `refActions`, the
     * widget's reflection harvests both "grade-sheet" (kebab-case) and
     * "gradeSheet" (camelCase) into the Pass 2 whitelist as well.
     */
    public function actionGradeSheet(): string
    {
        return $this->render('grade-sheet', [
            'rows' => DemoDataStore::gradeSheetRows(),
        ]);
    }

    /**
     * RESULTS: NO tab lists "results" in its `actions`, so this page relies on
     * Pass 2 fallback. Since the bundle has no explicit `refActions`, the
     * widget auto-discovers actionResults() -> "results", and the Results tab's
     * `ref` token "ref=results" matches the current URL when linked with
     * ?ref=results (as in the registry tab URL).
     */
    public function actionResults(): string
    {
        return $this->render('results', [
            'rows' => DemoDataStore::resultsRows(),
        ]);
    }

    private function findModel(int $id): array
    {
        $exam = DemoDataStore::findExam($id);
        if ($exam === null) {
            throw new NotFoundHttpException("Exam #{$id} was not found in the static demo data.");
        }

        return $exam;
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

    private function fillFromPost(array &$exam): void
    {
        $post = $this->request->post('exam', []);
        $exam['title'] = trim((string)($post['title'] ?? ''));
        $exam['subject'] = trim((string)($post['subject'] ?? ''));
        $exam['class_id'] = (int)($post['class_id'] ?? 0);
        $exam['exam_date'] = trim((string)($post['exam_date'] ?? ''));
        $exam['max_score'] = (int)($post['max_score'] ?? 0);
    }

    /**
     * @return string[]
     */
    private function validate(array $exam): array
    {
        $errors = [];

        if ($exam['title'] === '') {
            $errors[] = 'Exam title is required.';
        }
        if ($exam['subject'] === '') {
            $errors[] = 'Subject is required.';
        }
        if (DemoDataStore::findClass((int)$exam['class_id']) === null) {
            $errors[] = 'Please choose an existing class.';
        }
        if ($exam['exam_date'] === '' || strtotime($exam['exam_date']) === false) {
            $errors[] = 'Exam date must be a valid date (YYYY-MM-DD).';
        }
        if ($exam['max_score'] < 1) {
            $errors[] = 'Max score must be at least 1.';
        }

        return $errors;
    }
}
