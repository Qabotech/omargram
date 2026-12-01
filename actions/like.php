<?php
/**
 * AJAX endpoint: toggles the like of the logged-in user on a post.
 * POST postId=<id>   ->   {"liked": true|false, "likes": <new total>}
 */
require __DIR__ . '/../app/bootstrap.php';

if (!is_post_request() || !isset($_POST['postId'])) {
    json_response(['error' => 'bad request'], 400);
}
if (!Auth::check()) {
    json_response(['error' => 'login required'], 401);
}

$result = PostRepository::toggleLike((int) $_POST['postId'], Auth::id());
if ($result === null) {
    json_response(['error' => 'post not found'], 404);
}

json_response($result);
