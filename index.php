<?php
require __DIR__ . '/app/bootstrap.php';
Auth::requireLogin();

$stories  = StoryRepository::all();
$posts    = PostRepository::feed(Auth::id());
$comments = CommentRepository::forPosts(array_column($posts, 'Post_ID'));

view('head', ['title' => 'Omargram', 'css' => ['home'], 'js' => ['stories']]);
?>

<div class="overlay"></div>
<main class="flex aic fd-col jcc">
    <div id="stories">

        <i class="fa-solid fa-angle-left"></i>
        <div class="stories flex aic jcs">

            <?php foreach ($stories as $story) { ?>
                <div class="story flex aic jcc fd-col s-id<?= (int) $story['user_id'] ?>">
                    <div class="img">
                        <img src="<?= e(media_url('stories', $story['image'])) ?>" alt="">
                    </div>
                    <div class="text">
                        <div class="acc flex aic"
                            data-href="<?= e(url('showuser/?user_id=' . (int) $story['user_id'])) ?>">
                            <img src="<?= e(media_url('avatars', $story['user_avatar'])) ?>" alt="">
                            <h4>
                                <?= e($story['username']) ?>
                            </h4>
                        </div>
                        <div class="description">
                            <p>
                                <?= e($story['text']) ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php } ?>

        </div>
        <i class="fa-solid fa-angle-right"></i>
    </div>

    <div id="posts" class="flex fd-col jcc aic">
        <?php foreach ($posts as $post) {
            $postComments = isset($comments[(int) $post['Post_ID']]) ? $comments[(int) $post['Post_ID']] : [];
            view('post_card', ['post' => $post, 'comments' => $postComments]);
        } ?>
    </div>
</main>

<?php view('footer'); ?>
