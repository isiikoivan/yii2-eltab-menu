<?php

/** @var yii\web\View $this */
/** @var array $exam */
/** @var string[] $errors */
/** @var array $classes */

use yii\helpers\Html;

$this->title = 'Edit exam — ' . $exam['title'];
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Pass 1 — direct action match ("update")',
    'note' => 'The <strong>All Exams</strong> tab lists <code>update</code> in its <code>actions</code>, '
        . 'so it stays active on this edit form as well.',
]) ?>

<h1 class="h3 mb-3">Edit exam: <?= Html::encode($exam['title']) ?></h1>

<?= $this->render('_form', [
    'exam' => $exam,
    'errors' => $errors,
    'classes' => $classes,
    'cancelUrl' => ['view', 'id' => $exam['id']],
]) ?>
