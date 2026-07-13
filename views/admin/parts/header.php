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
    <link rel="stylesheet" href="/assets/css/admin.css" />
    <?php
        if (!empty($css)) {
            foreach ($css as $file) {
                echo "<link rel='stylesheet' href='/assets/css/$file' />";
            }
        }
    ?>
</head>
<?php $bodyClass = trim('app-body admin-body ' . ($bodyClass ?? '')); ?>
<body class="<?= $bodyClass ?>">
<header class="app-header shadow-sm">
    <?php Core\View::render('admin/parts/navigation') ?>
</header>
<main id="main-content" class="app-main">
    <div class="container notification-container" aria-live="polite">
        <div class="row">
            <div class="col-12">
<!--                --><?php //= showNotifications() ?>
            </div>
        </div>
    </div>
