<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greeting with username</title>
</head>
<body>
    <form action="" method="get">
        Username:
        <input type="text" name="userName">
        <button type="submit">submit</button>
    </form>
</body>
</html>

<?php
    $userName = $_GET["userName"];
    echo "<br><h1> Greeting young lady/man: $userName<h1>";
?>