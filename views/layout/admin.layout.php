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
        <form action="logout" method="post">
            <?= csrf() ?>
            <input type="hidden" name="logout" value="logout">
            <button type="submit">Logout</button>
        </form>
    </nav>
    <?= $content ?>
</body>
</html>