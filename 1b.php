<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>shell command</title>
</head>
<body>
    <form action="" method="post">
        Unix/windows command:
        <input type="text" name="command">
        <button type="submit">submit</button>
    </form>
</body>
</html>


<?php
    $command = $_POST["command"];
    $output = shell_exec($command);

    echo "<pre> $output </pre>";
?>