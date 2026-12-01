<?php
require __DIR__ . '/../app/bootstrap.php';

if (!is_post_request() || !isset($_POST['login'])) {
    redirect('sys/');
}

$email    = trim(isset($_POST['email']) ? (string) $_POST['email'] : '');
$password = isset($_POST['PWD']) ? (string) $_POST['PWD'] : '';

if ($email === '' || $password === '') {
    redirect('sys/?error=emptyInput');
}
if (!Auth::attempt($email, $password)) {
    redirect('sys/?error=WrongLogin');
}

redirect('userprofile/?hiUser');
