<?php

/** @var yii\web\View $this */
/** @var array $student */
/** @var string[] $errors */
/** @var array $classes */

use yii\helpers\Html;

$this->title = 'Create student — Static CRUD demo';
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Pass 1 — direct action match ("create")',
    'note' => 'Creating a student is action <code>create</code>, listed in the <strong>Student Roster</strong> '
        . 'tab\'s <code>actions</code>. The tab remains active on the form and after the redirect to <code>view</code>.',
]) ?>

<h1 class="h3 mb-3">New student</h1>

<?= $this->render('_form', [
    'student' => $student,
    'errors' => $errors,
    'classes' => $classes,
    'cancelUrl' => ['index'],
]) ?>
