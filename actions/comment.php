<?php
/** Form handler: adds a comment of the logged-in user to a post. */
require __DIR__ . '/../app/bootstrap.php';
Auth::requireLogin();

if (is_post_request() && isset($_POST['post_id'], $_POST['comment'])) {
    $postId  = (int) $_POST['post_id'];
    $comment = trim((string) $_POST['comment']);

    if ($comment !== '' && PostRepository::find($postId, Auth::id()) !== null) {
        CommentRepository::add($postId, Auth::id(), mb_substr($comment, 0, 1000));
    }
}

redirect_back('');
