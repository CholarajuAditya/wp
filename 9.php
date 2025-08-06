<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Book</title>
</head>
<body>
    <h2>Search Book by Title</h2>
    <form action="" method="post">
        Title: <input type="text" name="title" required>
        <button type="submit">Search</button>
    </form>

    <hr>

    <?php
    $conn = new mysqli("localhost", "root", "password", "test_db");

    $title = $_POST["title"];

    $query = "SELECT * FROM books WHERE title LIKE '%$title%'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        echo "<h3>Search Results for '$title'</h3>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr>
                <th>Title</th>
                <th>Authors</th>
                <th>Edition</th>
                <th>Publication</th>
                </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['title']}</td>
                    <td>{$row['authors']}</td>
                    <td>{$row['edition']}</td>
                    <td>{$row['publication']}</td>
                    </tr>";
        }

        echo "</table>";
    } else {
        echo "<p><strong>No books found matching '$title'.</strong></p>";
    }

    $conn->close();
    ?>
</body>
</html>
