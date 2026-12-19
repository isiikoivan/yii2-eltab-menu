<?php

/** @var yii\web\View $this */
/** @var array $exam */
/** @var string[] $errors */
/** @var array $classes */

$this->title = 'Create exam — Static CRUD demo';
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Pass 1 — direct action match ("create")',
    'note' => 'The <strong>All Exams</strong> tab lists <code>create</code> in its <code>actions</code>, '
        . 'keeping the tab active while the exam form is open.',
]) ?>

<h1 class="h3 mb-3">New exam</h1>

<?= $this->render('_form', [
    'exam' => $exam,
    'errors' => $errors,
    'classes' => $classes,
    'cancelUrl' => ['index'],
]) ?>
