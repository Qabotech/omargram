<?php
/** Form handler for new posts and new stories (user = logged-in user, never taken from the form). */
require __DIR__ . '/../app/bootstrap.php';
Auth::requireLogin();

if (!is_post_request()) {
    redirect('post/');
}

$isStory     = isset($_POST['Story']);
$isPost      = isset($_POST['Post']);
$description = trim(isset($_POST['description']) ? (string) $_POST['description'] : '');

if (!$isStory && !$isPost) {
    redirect('post/');
}

$file = Uploads::saveImage(isset($_FILES['image']) ? $_FILES['image'] : null, $isStory ? 'stories' : 'posts');
if ($file === null) {
    redirect('post/?error=' . (isset($_FILES['image']) && Uploads::wasSent($_FILES['image']) ? 'uploadFail' : 'emptyInput'));
}

if ($isStory) {
    StoryRepository::create(Auth::id(), $description, $file);
} else {
    PostRepository::create(Auth::id(), $description, $file);
}

redirect('');
