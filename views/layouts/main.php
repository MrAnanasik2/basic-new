<?php

/* @var $this \yii\web\View */
/* @var $content string */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap4\Breadcrumbs;
use yii\bootstrap4\Html;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>


<header>
    <?php
    NavBar::begin([
        'brandLabel' => 'EcoBike',
        'brandUrl' => ['/site/index'],
        'options' => [
            'class' => 'navbar navbar-expand-md navbar-dark fixed-top',
            'style' => 'background-color: #315C43;',
        ],
    ]);

    
$items = [
    ['label' => 'Главная', 'url' => ['/site/index']],
    ['label' => 'Велосипеды', 'url' => ['/bike']],
    ['label' => 'Контакт', 'url' => ['/site/contact']],
    ['label' => 'Создать заявку', 'url' => ['/rental/create']],
];

if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin()) {
    $items[] = ['label' => 'Админ-панель', 'url' => ['/admin/index']];
}

if (Yii::$app->user->isGuest) {
    $items[] = ['label' => 'Войти', 'url' => ['/site/login']];
} else {
    $items[] = '<li>'
        . Html::beginForm(['/site/logout'], 'post', ['class' => 'form-inline'])
        . Html::submitButton(
            'Выйти (' . Html::encode(Yii::$app->user->identity->name ?: Yii::$app->user->identity->email) . ')',
            ['class' => 'btn btn-link logout text-white']
        )
        . Html::endForm()
        . '</li>';
}

echo Nav::widget([
    'options' => ['class' => 'navbar-nav ml-auto'],
    'items' => $items,
    'encodeLabels' => false, // важно: последний пункт — HTML, не должен кодироваться
]);
?>
</header>




<main class="container mt-5 pt-5">
    <?= Alert::widget() ?>
    <?php foreach (Yii::$app->session->getAllFlashes() as $type => $messages): ?>
    <?php foreach ($messages as $message): ?>
        <div class="alert alert-<?= $type === 'error' ? 'danger' : 'success' ?>">
            <?= Html::encode($message) ?>
        </div>
    <?php endforeach; ?>
<?php endforeach; ?>
    <?= $content ?>
</main>



<footer class="footer mt-auto py-3 text-muted">
    <div class="container">
        <p class="float-left">&copy; My Company <?= date('Y') ?></p>
        <p class="float-right"><?= Yii::powered() ?></p>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
