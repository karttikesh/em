<!DOCTYPE html>
<html lang="en">
<head>
    <base href="<?= BASE_URL ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/main.css">
    <title><?= $title ?? "This is title" ?></title>
</head>
<body>
    <?php
        $alert = getAlert();
        if($alert){
    ?>
    <div class="alert alert-<?= $alert[1] ?>">
        <p><?= $alert[0] ?></p>
    </div>
    <?php
        }
    ?>
    <?= $content ?>

    <script>
        const alertMsg = document.querySelector('.alert');
        if(alertMsg){
            setTimeout(() =>{
                alertMsg.classList.add('show');
            }, 2000)
            setTimeout(() =>{
                alertMsg.classList.remove('show');
            }, 6000)
        }
    </script>
</body>
</html>