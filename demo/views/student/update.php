<?php

/** @var yii\web\View $this */
/** @var array $student */
/** @var string[] $errors */
/** @var array $classes */

use yii\helpers\Html;

$this->title = 'Edit student — ' . $student['name'];
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Pass 1 — direct action match ("update")',
    'note' => 'Updating a student is action <code>update</code>, also listed in the <strong>Student Roster</strong> '
        . 'tab\'s <code>actions</code>, so the same tab stays highlighted.',
]) ?>

<h1 class="h3 mb-3">Edit student: <?= Html::encode($student['name']) ?></h1>

<?= $this->render('_form', [
    'student' => $student,
    'errors' => $errors,
    'classes' => $classes,
    'cancelUrl' => ['view', 'id' => $student['id']],
]) ?>
