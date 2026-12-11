<!DOCTYPE html>
<html lang="en">
<head>
    <base href="<?= BASE_URL ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/admin.css">
    <title><?= $title ?? "Admin Portal" ?></title>
</head>
<body>
    <nav>
        <h1 class="brand">KKS Infotech</h1>
        <div class="nav-links">
            <ul>
                <li><a href="admin/change_password" class="btn btn-light">Change password</a></li>
            </ul>

            <form action="logout" method="post">
                <?= csrf() ?>
                <input type="hidden" name="logout" value="logout">
                <button type="submit" class="btn btn-warning">Logout</button>
            </form>
        </div>
    </nav>
    <?= $content ?>
</body>
</html>