<?php
require __DIR__ . '/../app/bootstrap.php';
Auth::requireLogin();

$me = Auth::user();

view('head', ['title' => 'Profil - Omargram', 'css' => ['userprofile']]);
?>

<main class="flex jcc aic fd-col show">
    <img src="<?= e(media_url('avatars', $me['user_avatar'])) ?>" alt="">
    <h1><?= e($me['username']) ?></h1>
    <h1><?= e($me['email']) ?></h1>
    <h2> <a href="<?= e(url('logout/')) ?>">Logout</a></h2>

</main>
<?php view('footer'); ?>
