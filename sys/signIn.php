<?php
require __DIR__ . '/../app/bootstrap.php';

if (!is_post_request() || !isset($_POST['signIn'])) {
    redirect('sys/?mode=Einloggen');
}

$username = trim(isset($_POST['username']) ? (string) $_POST['username'] : '');
$email    = trim(isset($_POST['email']) ? (string) $_POST['email'] : '');
$password = isset($_POST['PWD']) ? (string) $_POST['PWD'] : '';
$rePwd    = isset($_POST['rePWD']) ? (string) $_POST['rePWD'] : '';
$avatar   = isset($_FILES['avatar']) ? $_FILES['avatar'] : null;

$back = 'sys/?mode=Registrieren&error=';

if ($username === '' || $email === '' || $password === '' || $rePwd === '') {
    redirect($back . 'emptyInput');
}
if (mb_strlen($username) > 50 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
    redirect($back . 'InvalidEmail');
}
if ($password !== $rePwd) {
    redirect($back . 'PWDnoMatch');
}
if (UserRepository::findByEmail($email) !== null) {
    redirect($back . 'EmailTaken');
}

// The profile picture is optional; if one is sent it must be a valid image.
$avatarFile = '';
if (Uploads::wasSent($avatar)) {
    $avatarFile = Uploads::saveImage($avatar, 'avatars');
    if ($avatarFile === null) {
        redirect($back . 'uploadFail');
    }
}

UserRepository::create($username, $email, password_hash($password, PASSWORD_DEFAULT), $avatarFile);
redirect('sys/?mode=Einloggen&error=none');
