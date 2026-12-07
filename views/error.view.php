<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error <?= $errorCode ?></title>
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }
        body{
            width: 100%;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        main{
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        h1{
            font-size: 4rem;
            color: #282829;
        }

        p{
            /* width: clamp(50%, 60%, 80%); */
            width: 100%;
            padding: 0.5rem;
            font-size: 1.5rem;
            font-weight: bold;
            text-align: center;
            color: #bf91ab;
            background-color: #1a010f;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body>
    <main>
        <?php
            $errorDiscription = [
                400 => 'Bad request',
                401 => 'Unautorized',
                403 => 'Forbidden',
                404 => 'Page not found',
                405 => 'Method not allowed',
                408 => 'Request timeout',
                409 => 'Conflict',
                415 => 'Unsupported media type',
            ];
        ?>
        <h1>ERROR <?= $errorCode ?></h1>
        <p><?= $errorDiscription[$errorCode] ?></p>
    </main>
</body>
</html>