<section class="login-page">
    <h1>Login</h1>

    <form action="" method="post" autocomplete="off">
        <?= csrf('login') ?>
        <input type="text" name="username" placeholder="Username" autocomplete="nope">
        <input type="password" name="password" placeholder="Password" autocomplete="new-password">
        <button type="submit">Login</button>
    </form>
</section>