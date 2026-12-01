<?php
/**
 * Page header. Variables (all optional):
 *   $title   page title
 *   $css     extra stylesheets from assets/css/ (without .css), e.g. ['home']
 *   $js      extra scripts from assets/js/ (without .js), e.g. ['stories']
 *   $showNav false on the login page
 */
$title   = isset($title) ? $title : 'Omargram';
$css     = isset($css) ? $css : [];
$js      = isset($js) ? $js : [];
$showNav = isset($showNav) ? $showNav : true;
?>
<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>

    <link rel="stylesheet" href="<?= e(asset('css/main.css')) ?>">
<?php foreach ($css as $name) { ?>
    <link rel="stylesheet" href="<?= e(asset('css/' . $name . '.css')) ?>">
<?php } ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <script>window.OMARGRAM = { baseUrl: <?= json_encode(BASE_URL) ?> };</script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js" defer></script>
    <script src="<?= e(asset('js/main.js')) ?>" defer></script>
<?php foreach ($js as $name) { ?>
    <script src="<?= e(asset('js/' . $name . '.js')) ?>" defer></script>
<?php } ?>
</head>

<body>
<?php if ($showNav) { view('nav'); } ?>
