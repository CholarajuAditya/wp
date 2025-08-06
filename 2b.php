<?php
    $file = "2b_counter.txt";

    if(!file_exists($file)){
        file_put_contents($fiel, 0);
    }

    $count = file_get_contents($file);
    $count++;

    file_put_contents($file, $count);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Visitor Counter</title>
</head>
<body>
    <h2>Simple Visitor Counter</h2>
    <p>Total visitors: <strong><?php echo $count; ?></strong></p>
</body>
</html>
