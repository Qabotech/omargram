<?php
require __DIR__ . '/../app/bootstrap.php';
Auth::requireLogin();

$users = UserRepository::all();

view('head', ['title' => 'Suche - Omargram', 'css' => ['search'], 'js' => ['search']]);
?>
<main>
    <label for="search-input">Suchen</label>
    <input type="search" id="search-input" placeholder="Suche..">
    <div id="results" class="flex fd-col aic jcc">
        <?php foreach ($users as $user) { ?>
            <a href="<?= e(url('showuser/?user_id=' . (int) $user['ID'])) ?>">
                <div class="acc">
                    <img src="<?= e(media_url('avatars', $user['user_avatar'])) ?>" alt="">
                    <h2 class="headLine">
                        <?= e($user['username']) ?>
                    </h2>
                </div>
            </a>
        <?php } ?>
    </div>
</main>

<?php view('footer'); ?>
