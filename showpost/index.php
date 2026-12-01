<?php
require __DIR__ . '/../app/bootstrap.php';

// Public on purpose: shared post links must work for people who are not logged in.
$postId = isset($_GET['postid']) ? (int) $_GET['postid'] : 0;
$post   = $postId > 0 ? PostRepository::find($postId, (int) Auth::id()) : null;

view('head', ['title' => 'Post - Omargram', 'css' => ['showpost']]);
?>

<?php if ($post) {
    $comments = CommentRepository::forPosts([$post['Post_ID']]);
    ?>
    <main>
        <div id="posts" class="flex fd-col jcc aic">
            <?php view('post_card', [
                'post'     => $post,
                'comments' => isset($comments[(int) $post['Post_ID']]) ? $comments[(int) $post['Post_ID']] : [],
            ]); ?>
        </div>
    </main>
<?php } else { ?>
    <main class="flex jcc aic">
        <h1 style="font-size:3em;"> Post Nicht gefunden <i class="fa-solid fa-circle-exclamation"></i></h1>
    </main>
<?php } ?>

<?php view('footer'); ?>
