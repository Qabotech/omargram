<?php
require __DIR__ . '/../app/bootstrap.php';

// Public on purpose: profile links can be shared.
$userId = isset($_GET['user_id']) ? (int) $_GET['user_id'] : 0;
$user   = $userId > 0 ? UserRepository::findById($userId) : null;

view('head', ['title' => ($user ? $user['username'] : 'Profil') . ' - Omargram', 'css' => ['showuser']]);
?>

<?php if ($user) {
    $posts    = PostRepository::byUser($user['ID'], (int) Auth::id());
    $comments = CommentRepository::forPosts(array_column($posts, 'Post_ID'));
    ?>
    <main>
        <div class="flex jcs aic ">
            <img src="<?= e(media_url('avatars', $user['user_avatar'])) ?>" alt="">
            <h1>
                <?= e($user['username']) ?>
                <br>
                <span id="seit">
                    seit
                    <?= e(format_date($user['Date'])) ?>
                </span>
            </h1>
        </div>
        <div id="posts" class="flex fd-col jcc aic">
            <?php foreach ($posts as $post) {
                $postComments = isset($comments[(int) $post['Post_ID']]) ? $comments[(int) $post['Post_ID']] : [];
                view('post_card', ['post' => $post, 'comments' => $postComments]);
            } ?>
        </div>
    </main>
<?php } else { ?>
    <main class="flex jcc aic">
        <h1 style="font-size:3em;"> Benutzer Nicht gefunden <i class="fa-solid fa-circle-exclamation"></i></h1>
    </main>
<?php } ?>

<?php view('footer'); ?>
