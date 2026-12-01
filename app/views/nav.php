<?php $me = Auth::user(); ?>
<nav>
    <?php view('logo'); ?>
    <a href="<?= e(url('')) ?>">
        <li class="flex aic">
            <i class="fa-solid fa-house"></i>
            <h2>Home</h2>
        </li>
    </a>
    <a href="<?= e(url('search/')) ?>">
        <li class="flex aic">
            <i class="fa-solid fa-magnifying-glass"></i>
            <h2>Search</h2>
        </li>
    </a>
    <a href="<?= e(url('post/')) ?>">
        <li class="flex aic">
            <i class="fa-regular fa-square-plus"></i>
            <h2>Create</h2>
        </li>
    </a>
    <a href="<?= e(url('userprofile/')) ?>">
        <li class="flex aic">
            <img src="<?= e(media_url('avatars', $me ? $me['user_avatar'] : '')) ?>" alt="avatar" id="nav-profile">
            <h2>Profile</h2>
        </li>
    </a>
</nav>
