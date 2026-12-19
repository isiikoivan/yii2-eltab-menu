<?php

declare(strict_types=1);

namespace app\components;

use Yii;

/**
 * DemoDataStore
 * -------------
 * Tiny session-backed data provider that lets this demo application run full CRUD
 * workflows WITHOUT a database. It is only here so visitors can create, read, update
 * and delete records while testing the tab-menu widget.
 *
 * Every collection is seeded with static demo rows, then persisted in the PHP session
 * as plain PHP arrays. Deleting the session or clicking "Reset static data" restores
 * the original seed rows.
 *
 * This class is DEMO INFRASTRUCTURE — it is unrelated to the EltabMenuWidget package.
 */
final class DemoDataStore
{
    private const KEY_CLASSES = 'demo.data.classes';
    private const KEY_STUDENTS = 'demo.data.students';
    private const KEY_EXAMS = 'demo.data.exams';

    /**
     * Wipe all demo collections so the seeds are loaded again on next access.
     */
    public static function reset(): void
    {
        $session = Yii::$app->session;
        $session->remove(self::KEY_CLASSES);
        $session->remove(self::KEY_STUDENTS);
        $session->remove(self::KEY_EXAMS);
    }

    // ------------------------------------------------------------------
    // SCHOOL CLASSES
    // ------------------------------------------------------------------

    /**
     * @return array<int, array{id:int, name:string, teacher:string, room:string, capacity:int}>
     */
    public static function classes(): array
    {
        $rows = Yii::$app->session->get(self::KEY_CLASSES);
        if (!is_array($rows)) {
            $rows = self::seedClasses();
            Yii::$app->session->set(self::KEY_CLASSES, $rows);
        }

        return $rows;
    }

    public static function saveClasses(array $classes): void
    {
        Yii::$app->session->set(self::KEY_CLASSES, array_values($classes));
    }

    public static function findClass(int $id): ?array
    {
        foreach (self::classes() as $class) {
            if ((int)$class['id'] === $id) {
                return $class;
            }
        }

        return null;
    }

    // ------------------------------------------------------------------
    // STUDENTS
    // ------------------------------------------------------------------

    /**
     * @return array<int, array{
     *     id:int, name:string, admission_no:string, class_id:int, email:string,
     *     status:string, attendance_present:int, attendance_total:int,
     *     fees_paid:int, fees_total:int
     * }>
     */
    public static function students(): array
    {
        $rows = Yii::$app->session->get(self::KEY_STUDENTS);
        if (!is_array($rows)) {
            $rows = self::seedStudents();
            Yii::$app->session->set(self::KEY_STUDENTS, $rows);
        }

        return $rows;
    }

    public static function saveStudents(array $students): void
    {
        Yii::$app->session->set(self::KEY_STUDENTS, array_values($students));
    }

    public static function findStudent(int $id): ?array
    {
        foreach (self::students() as $student) {
            if ((int)$student['id'] === $id) {
                return $student;
            }
        }

        return null;
    }

    // ------------------------------------------------------------------
    // EXAMS
    // ------------------------------------------------------------------

    /**
     * @return array<int, array{id:int, title:string, subject:string, class_id:int, exam_date:string, max_score:int}>
     */
    public static function exams(): array
    {
        $rows = Yii::$app->session->get(self::KEY_EXAMS);
        if (!is_array($rows)) {
            $rows = self::seedExams();
            Yii::$app->session->set(self::KEY_EXAMS, $rows);
        }

        return $rows;
    }

    public static function saveExams(array $exams): void
    {
        Yii::$app->session->set(self::KEY_EXAMS, array_values($exams));
    }

    public static function findExam(int $id): ?array
    {
        foreach (self::exams() as $exam) {
            if ((int)$exam['id'] === $id) {
                return $exam;
            }
        }

        return null;
    }

    // ------------------------------------------------------------------
    // HELPERS & STATIC REPORT DATA
    // ------------------------------------------------------------------

    /**
     * Return the next auto-increment ID for a collection of rows.
     */
    public static function nextId(array $rows): int
    {
        $max = 0;
        foreach ($rows as $row) {
            $max = max($max, (int)($row['id'] ?? 0));
        }

        return $max + 1;
    }

    /**
     * Static rows used by StudentController::actionReportCard().
     * The URL for that page is deliberately linked with "?ref=report-cards".
     */
    public static function reportCardRows(): array
    {
        return [
            ['student' => 'Amina Yusuf', 'admission_no' => 'STU-1001', 'subject' => 'Mathematics', 'score' => 82, 'grade' => 'A'],
            ['student' => 'Amina Yusuf', 'admission_no' => 'STU-1001', 'subject' => 'English', 'score' => 74, 'grade' => 'B'],
            ['student' => 'Brian Otieno', 'admission_no' => 'STU-1002', 'subject' => 'Mathematics', 'score' => 65, 'grade' => 'B'],
            ['student' => 'Brian Otieno', 'admission_no' => 'STU-1002', 'subject' => 'English', 'score' => 58, 'grade' => 'C'],
            ['student' => 'Chloe Mwangi', 'admission_no' => 'STU-1003', 'subject' => 'Mathematics', 'score' => 91, 'grade' => 'A'],
            ['student' => 'Chloe Mwangi', 'admission_no' => 'STU-1003', 'subject' => 'English', 'score' => 88, 'grade' => 'A'],
        ];
    }

    /**
     * Static rows used by ExamsTestController::actionGradeSheet().
     */
    public static function gradeSheetRows(): array
    {
        return [
            ['student' => 'Amina Yusuf', 'admission_no' => 'STU-1001', 'exam' => 'Midterm Mathematics', 'score' => 82, 'max_score' => 100],
            ['student' => 'Brian Otieno', 'admission_no' => 'STU-1002', 'exam' => 'Midterm Mathematics', 'score' => 65, 'max_score' => 100],
            ['student' => 'Chloe Mwangi', 'admission_no' => 'STU-1003', 'exam' => 'Midterm Mathematics', 'score' => 91, 'max_score' => 100],
            ['student' => 'Amina Yusuf', 'admission_no' => 'STU-1001', 'exam' => 'English Paper 1', 'score' => 74, 'max_score' => 100],
            ['student' => 'Chloe Mwangi', 'admission_no' => 'STU-1003', 'exam' => 'English Paper 1', 'score' => 88, 'max_score' => 100],
        ];
    }

    /**
     * Static rows used by ExamsTestController::actionResults().
     */
    public static function resultsRows(): array
    {
        return [
            ['exam' => 'Midterm Mathematics', 'subject' => 'Mathematics', 'class' => 'Grade 10A', 'entries' => 28, 'average' => 78.4, 'highest' => 96],
            ['exam' => 'English Paper 1', 'subject' => 'English', 'class' => 'Grade 10A', 'entries' => 28, 'average' => 71.2, 'highest' => 92],
            ['exam' => 'Science Practical', 'subject' => 'Biology', 'class' => 'Grade 10B', 'entries' => 26, 'average' => 69.8, 'highest' => 89],
        ];
    }

    private static function seedClasses(): array
    {
        return [
            ['id' => 1, 'name' => 'Grade 10A', 'teacher' => 'Mrs. Grace Wanjiku', 'room' => 'Block A-12', 'capacity' => 40],
            ['id' => 2, 'name' => 'Grade 10B', 'teacher' => 'Mr. Daniel Kimani', 'room' => 'Block A-14', 'capacity' => 38],
            ['id' => 3, 'name' => 'Grade 11 Science', 'teacher' => 'Ms. Faith Achieng', 'room' => 'Lab 2', 'capacity' => 32],
        ];
    }

    private static function seedStudents(): array
    {
        return [
            [
                'id' => 1, 'name' => 'Amina Yusuf', 'admission_no' => 'STU-1001', 'class_id' => 1,
                'email' => 'amina@example.test', 'status' => 'active',
                'attendance_present' => 52, 'attendance_total' => 60,
                'fees_paid' => 42000, 'fees_total' => 50000,
            ],
            [
                'id' => 2, 'name' => 'Brian Otieno', 'admission_no' => 'STU-1002', 'class_id' => 1,
                'email' => 'brian@example.test', 'status' => 'active',
                'attendance_present' => 45, 'attendance_total' => 60,
                'fees_paid' => 25000, 'fees_total' => 50000,
            ],
            [
                'id' => 3, 'name' => 'Chloe Mwangi', 'admission_no' => 'STU-1003', 'class_id' => 2,
                'email' => 'chloe@example.test', 'status' => 'active',
                'attendance_present' => 58, 'attendance_total' => 60,
                'fees_paid' => 50000, 'fees_total' => 50000,
            ],
            [
                'id' => 4, 'name' => 'David Kamau', 'admission_no' => 'STU-1004', 'class_id' => 3,
                'email' => 'david@example.test', 'status' => 'suspended',
                'attendance_present' => 30, 'attendance_total' => 60,
                'fees_paid' => 10000, 'fees_total' => 50000,
            ],
        ];
    }

    private static function seedExams(): array
    {
        return [
            ['id' => 1, 'title' => 'Midterm Mathematics', 'subject' => 'Mathematics', 'class_id' => 1, 'exam_date' => '2026-03-12', 'max_score' => 100],
            ['id' => 2, 'title' => 'English Paper 1', 'subject' => 'English', 'class_id' => 1, 'exam_date' => '2026-03-14', 'max_score' => 100],
            ['id' => 3, 'title' => 'Science Practical', 'subject' => 'Biology', 'class_id' => 2, 'exam_date' => '2026-03-18', 'max_score' => 50],
        ];
    }
}
