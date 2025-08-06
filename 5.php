<!-- table structure:
 TABLE users (
    name VARCHAR(100),
    age INT
); -->

<?php
    $conn = new mysqli("localhost", "root", "password", "test_db");
    $result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sql table data</title>
    <style>
        table {
        border-collapse: collapse;
        width: 60%;
    }
    th, td {
        border: 1px solid black;
        padding: 8px;
        text-align: center;
    }
    </style>
</head>
<body>
    <table>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <?php foreach ($row as $value): ?>
                <td><?php echo $value; ?></td>
            <?php endforeach; ?>
        </tr>
    <?php endwhile; ?>
</table>
</body>
</html>

