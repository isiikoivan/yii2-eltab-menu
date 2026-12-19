<?php

/** @var yii\web\View $this */
/** @var array $class */
/** @var string[] $errors */

use yii\helpers\Html;

$this->title = 'Edit class — ' . $class['name'];
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Pass 1 — direct match on kebab-case action ID "update-class"',
    'note' => 'Method <code>actionUpdateClass()</code> is routed as <code>school/update-class?id=...</code>. '
        . '<code>controller-&gt;action-&gt;id</code> is <code>update-class</code>, which is listed in the '
        . '<strong>Classes &amp; Rooms</strong> tab\'s <code>actions</code> array.',
]) ?>

<h1 class="h3 mb-3">Edit class: <?= Html::encode($class['name']) ?></h1>

<?= $this->render('_class_form', [
    'class' => $class,
    'errors' => $errors,
]) ?>
