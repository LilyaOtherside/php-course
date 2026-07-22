<!Doctype html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <?php if (isset($headTitle)): ?>
        <title><?= $headTitle ?></title>
    <?php endif; ?>
    <link rel="stylesheet" href="/assets/libs/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="/assets/libs/fontawesome/css/all.min.css" />
    <link rel="stylesheet" href="/assets/css/main.css" />
</head>
<?php $bodyClass = trim('app-body ' . ($bodyClass ?? '')); ?>
<body class="<?= $bodyClass ?>">
<header class="app-header shadow-sm">
    <?php Core\View::render('parts/navigation') ?>
</header>
<main id="main-content" class="app-main">
    <div class="container notification-container" aria-live="polite">
        <div class="row">
            <div class="col-12">
                <?= showNotifications() ?>
            </div>
        </div>
    </div>
