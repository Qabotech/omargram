<?php
/**
 * One post incl. like bar, comment form and comments.
 * Variables: $post (row from PostRepository), $comments (list of comment rows)
 */
$pid   = (int) $post['Post_ID'];
$liked = !empty($post['liked_by_me']);
?>
<div class="post">
    <div class="acc flex aic" data-href="<?= e(url('showuser/?user_id=' . (int) $post['user_id'])) ?>">
        <img src="<?= e(media_url('avatars', $post['user_avatar'])) ?>" alt="">

        <h3>
            <?= e($post['username']) ?> <span> am
                <?= e(format_date($post['Date'])) ?>
            </span>
        </h3>
    </div>
    <div class="img">
        <img src="<?= e(media_url('posts', $post['image'])) ?>" alt="">
    </div>
    <div class="lss-bar flex fd-col">
        <div class="flex">
            <?php if ($liked) { ?>
                <i class="fa-solid fa-heart like-post liked" id="like-post-<?= $pid ?>" data-post-id="<?= $pid ?>"></i>
            <?php } else { ?>
                <i class="fa-regular fa-heart like-post unliked" id="like-post-<?= $pid ?>" data-post-id="<?= $pid ?>"></i>
            <?php } ?>
            <i class="fa-regular fa-comment toggle-comments" data-target="#comment-form-<?= $pid ?>"></i>
            <i class="fa-regular fa-paper-plane share-post" data-url="<?= e(absolute_url('showpost/?postid=' . $pid)) ?>"></i>
        </div>
        <h3><span id="like-count-<?= $pid ?>"><?= (int) $post['likes'] ?></span> Likes</h3>
    </div>
    <div class="description">
        <h4>
            <?= e($post['username']) ?>
        </h4>
        <br>
        <p>
            <?= e($post['Description']) ?>
        </p>
    </div>
    <div class="comments">
        <form action="<?= e(url('actions/comment.php')) ?>" method="post" class="comment-form"
            id="comment-form-<?= $pid ?>">
            <input type="hidden" name="post_id" value="<?= $pid ?>">
            <textarea name="comment" id="comment-area" placeholder="Kommentiere.." required maxlength="1000"></textarea>
            <input type="submit" value="Kommentiere" name="send">
        </form>
    </div>
    <div class="comments-wrap">
        <?php foreach ($comments as $comment) { ?>
            <div class="comment">
                <div class="flex aic">
                    <img src="<?= e(media_url('avatars', $comment['user_avatar'])) ?>" alt="">
                    <h5>
                        <?= e($comment['username']) ?>
                    </h5>
                </div>
                <p>
                    <?= e($comment['comment']) ?>
                </p>
            </div>
        <?php } ?>
    </div>
</div>
