<!-- table structure:
 TABLE books (
    title VARCHAR(255),
    authors VARCHAR(255),
    edition VARCHAR(100),
    publication VARCHAR(255)
); 
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Entry</title>
</head>
<body>
    <h2>Enter Book Details</h2>
    <form action="" method="post">
        Title: <input type="text" name="title"><br><br>
        Authors: <input type="text" name="authors"><br><br>
        Edition: <input type="text" name="edition"><br><br>
        Publication: <input type="text" name="publication"><br><br>
        <button type="submit">Insert Book</button>
    </form>

    <hr>

    <?php
    $conn = new mysqli("localhost", "root", "password", "test_db");

    $title = $_POST["title"];
    $authors = $_POST["authors"];
    $edition = $_POST["edition"];
    $pub = $_POST["publication"];

    $insert = "INSERT INTO books VALUES ('$title', '$authors', '$edition', '$pub')";
    $res = $conn->query($insert);

    if ($res === TRUE) {
        echo "<strong>Book inserted successfully.</strong><br><br>";
    } else {
        echo "<strong>Error: " . $conn->error . "</strong><br><br>";
    }

    //current book table
    $result = $conn->query("SELECT * FROM books");

    if ($result instanceof mysqli_result) {
        echo "<h3>Current Book Records</h3>";
        echo "<table border='1' cellpadding='5'><tr>";
        while ($field = $result->fetch_field()) {
            echo "<th>{$field->name}</th>";
        }
        echo "</tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            foreach ($row as $val) {
                echo "<td>" . "<pre> $val </pre>" . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }

    $conn->close();
    ?>
</body>
</html>
