<?php
require __DIR__ . '/../app/bootstrap.php';

$mode   = isset($_GET['mode']) ? $_GET['mode'] : 'Einloggen';
$signin = $mode === 'Registrieren' ? 'show' : 'hide';
$login  = $mode === 'Registrieren' ? 'hide' : 'show';

$messages = [
    'emptyInput'   => 'Bitte alle Felder ausfüllen.',
    'InvalidEmail' => 'Ungültige E-Mail-Adresse.',
    'PWDnoMatch'   => 'Die Passwörter stimmen nicht überein.',
    'EmailTaken'   => 'Diese E-Mail ist bereits registriert.',
    'uploadFail'   => 'Das Profilbild konnte nicht hochgeladen werden (erlaubt: JPG, PNG, GIF, WEBP bis 5 MB).',
    'WrongLogin'   => 'E-Mail oder Passwort ist falsch.',
    'none'         => 'Registrierung erfolgreich - du kannst dich jetzt einloggen.',
];
$error = isset($_GET['error'], $messages[$_GET['error']]) ? $_GET['error'] : '';

view('head', ['title' => 'Sign In - Omargram', 'css' => ['sys'], 'showNav' => false]);
?>
<div class="cont">
    <?php view('logo'); ?>
    <?php if ($error !== '') { ?>
        <p class="notice"><?= e($messages[$error]) ?></p>
    <?php } ?>

    <form action="<?= e(url('sys/signIn.php')) ?>" method="post" class="<?= $signin ?>" enctype="multipart/form-data">
        <input type="text" name="username" placeholder="Username">
        <input type="text" name="email" placeholder="Email">
        <input type="password" name="PWD" placeholder="Passwort">
        <input type="password" name="rePWD" placeholder="Passwort überprüfen">
        <input type="file" name="avatar" accept="image/*">
        <input type="submit" name="signIn" value="Registrieren">
        <h4>Schon mitglied ? <a href="./?mode=Einloggen">zu Einloggen</a></h4>
    </form>

    <form action="<?= e(url('sys/login.php')) ?>" method="post" class="<?= $login ?>">
        <input type="text" name="email" id="email" placeholder="Email">
        <input type="password" name="PWD" id="PWD" placeholder="Passwort">
        <input type="submit" name="login" value="Einloggen">
        <br>
        <h4>Nicht mitglied ? <a href="./?mode=Registrieren">zu Registrieren</a></h4>
    </form>
</div>
<?php view('footer'); ?>
