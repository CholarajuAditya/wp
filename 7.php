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
    <title>SQL Query Executor</title>
</head>
<body>
    <table>
        <form action="" method="post">
            Query: <input type="text" name="query">
            <br>
            <button>run</button>
        </form>
    </table>
</body>
</html>



<?php
    $conn = new mysqli("localhost", "root", "password", "test_db");
    $query = $_POST["query"];
    $result = $conn->query($query);

    if ($result === TRUE) {
            echo "<strong>Query executed successfully.</strong>";
        } elseif ($result instanceof mysqli_result) {
            echo "<table border='1' cellpadding='5'><tr>";
            // Print column headers
            while ($field = $result->fetch_field()) {
                echo "<th>{$field->name}</th>";
            }
            echo "</tr>";

            // Print rows
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                foreach ($row as $value) {
                    echo "<td>$value</td>";
                }
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<strong>Error: " . $conn->error . "</strong>";
        }

        $conn->close();
?>