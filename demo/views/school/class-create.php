<?php

/** @var yii\web\View $this */
/** @var array $class */
/** @var string[] $errors */

$this->title = 'Create class — Static CRUD demo';
?>
<?= $this->render('//shared/_context', [
    'feature' => 'Pass 1 — direct match on kebab-case action ID "create-class"',
    'note' => 'Method <code>actionCreateClass()</code> is routed as <code>school/create-class</code>, so '
        . '<code>controller-&gt;action-&gt;id</code> is <code>create-class</code>. It is listed in the '
        . '<strong>Classes &amp; Rooms</strong> tab\'s <code>actions</code> array.',
]) ?>

<h1 class="h3 mb-3">New class</h1>

<?= $this->render('_class_form', [
    'class' => $class,
    'errors' => $errors,
]) ?>
