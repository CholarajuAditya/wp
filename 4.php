<?php
    $time = date("H:i:s");
    echo "<h1> $time </h1>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clock</title>
</head>
<body>
    <script>
        setInterval(() => location.reload(), 1000);
    </script>
</body>
</html>