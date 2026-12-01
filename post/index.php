<?php
require __DIR__ . '/../app/bootstrap.php';
Auth::requireLogin();

$errors = [
    'emptyInput' => 'Bitte ein Bild auswählen.',
    'uploadFail' => 'Das Bild konnte nicht hochgeladen werden (erlaubt: JPG, PNG, GIF, WEBP bis 5 MB).',
];
$error = isset($_GET['error'], $errors[$_GET['error']]) ? $errors[$_GET['error']] : '';

view('head', ['title' => 'Create Post - Omargram', 'css' => ['post'], 'js' => ['post']]);
?>
<div class="cont">
    <br>
    <?php view('logo'); ?>
    <?php if ($error !== '') { ?>
        <p class="notice"><?= e($error) ?></p>
    <?php } ?>
    <div class="flex">
        <label for="post">Post:</label>
        <input type="checkbox" checked="true" id="post">
        <label for="post">Story:</label>
        <input type="checkbox" id="story">
    </div>
    <form id="post-form" action="<?= e(url('post/post.php')) ?>" method="post" enctype="multipart/form-data">
        <h4>Dein text:</h4>
        <textarea name="description" placeholder="Dein text Hier.."></textarea>
        <h4>Dein Bild:</h4>
        <input type="file" name="image" accept="image/*">
        <input type="submit" name="Post" value="Posten">
    </form>
    <form id="story-form" action="<?= e(url('post/post.php')) ?>" method="post" enctype="multipart/form-data">
        <h4>Dein text:</h4>
        <textarea name="description" placeholder="Dein text Hier.."></textarea>
        <h4>Dein Bild:</h4>
        <input type="file" name="image" accept="image/*">
        <input type="submit" name="Story" value="Story hochladen">
    </form>

</div>
<?php view('footer'); ?>
