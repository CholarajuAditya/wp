<!-- table structure:
 TABLE users (
    name VARCHAR(100),
    age INT
); -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>data insertion</title>
</head>
<body>
    <table>
        <form action="" method="get">
            name:
            <input type="text" name="name">
            <br>
            age:
            <input type="text" name="age">
            <button>submit</button>
        </form>
    </table>
</body>
</html>



<?php
    $conn = new mysqli("localhost", "root", "password", "test_db");
    $name = $_GET["name"];
    $age = $_GET["age"];
    $result = $conn->query("insert into users value ('$name', $age)");
    
    if ($result) {
        echo "Added new user! <br>";
    } else {
        echo "Error: " . $conn->error;
    }
?>