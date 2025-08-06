<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login status</title>
</head>
<body>
    <h1><?php echo $greeting?></h1>
    <p>
        webmaster status:
        <strong>
            <?php echo "webmaster is " . ($logged_in ? "logged in" : "not logged in") ?>
        </strong>
    </p>

    <form action="" method="post">
        <button name="login">Login as webmaster</button>
        <button name="logout">Logout</button>
    </form>
</body>
</html>


<?php
    if (isset($_POST['login'])) {
        $logged_in = true;
    }
    if (isset($_POST['logout'])) {
        $logged_in = false;
    }


    $hour = (int)date("H");

    if ($hour >= 5 && $hour < 12) {
    $greeting = "Good Morning!";
    } elseif ($hour >= 12 && $hour < 17) {
        $greeting = "Good Afternoon!";
    } elseif ($hour >= 17 && $hour < 21) {
        $greeting = "Good Evening!";
    } else {
        $greeting = "Good Night!";
    }
?>