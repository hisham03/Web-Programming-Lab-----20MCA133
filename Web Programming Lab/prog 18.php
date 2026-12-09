<!DOCTYPE html>
<html>

<head>
    <title>Library Management System</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
            text-align: center;
        }

        .container {
            width: 70%;
            margin: auto;
            background: white;
            padding: 20px;
            margin-top: 30px;
            border-radius: 10px;
        }

        input {
            padding: 10px;
            width: 80%;
            margin: 8px;
        }

        button {
            padding: 10px 20px;
            background: blue;
            color: white;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 10px;
        }

        th {
            background: #333;
            color: white;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Library Management System</h2>

        <?php

        // Database connection
        $conn = new mysqli("localhost", "root", "", "library_db");

        if ($conn->connect_error) {
            die("Connection Failed: " . $conn->connect_error);
        }

        // Insert book details
        if (isset($_POST['save'])) {

            $accession = $_POST['accession'];
            $title = $_POST['title'];
            $authors = $_POST['authors'];
            $edition = $_POST['edition'];
            $publisher = $_POST['publisher'];

            $stmt = $conn->prepare(
                "INSERT INTO books VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "issss",
                $accession,
                $title,
                $authors,
                $edition,
                $publisher
            );

            if ($stmt->execute()) {
                echo "<p style='color:green;'>Book Saved Successfully!</p>";
            } else {
                echo "<p style='color:red;'>Error: " .
                    htmlspecialchars($stmt->error) . "</p>";
            }

            $stmt->close();
        }

        ?>

        <h3>Enter Book Information</h3>

        <form method="POST">

            <input type="number" name="accession" placeholder="Accession Number" required><br>

            <input type="text" name="title" placeholder="Book Title" required><br>

            <input type="text" name="authors" placeholder="Authors" required><br>

            <input type="text" name="edition" placeholder="Edition" required><br>

            <input type="text" name="publisher" placeholder="Publisher" required><br>

            <button type="submit" name="save">
                Save Book
            </button>

        </form>

        <hr>

        <h3>Search Book</h3>

        <form method="GET">

            <input type="text" name="search" placeholder="Enter Book Title" required>

            <button type="submit">
                Search
            </button>

        </form>

        <?php

        // Search book by title
        if (isset($_GET['search'])) {

            $search = $_GET['search'];

            $stmt = $conn->prepare(
                "SELECT * FROM books WHERE title LIKE ?"
            );

            $searchTerm = "%" . $search . "%";
            $stmt->bind_param("s", $searchTerm);
            $stmt->execute();

            $result = $stmt->get_result();

            echo "<h3>Book Search Results</h3>";

            if ($result->num_rows > 0) {

                echo "<table>";

                echo "<tr>
                <th>Accession No</th>
                <th>Title</th>
                <th>Authors</th>
                <th>Edition</th>
                <th>Publisher</th>
              </tr>";

                while ($row = $result->fetch_assoc()) {

                    echo "<tr>";

                    echo "<td>" . htmlspecialchars($row['accession_no']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['authors']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['edition']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['publisher']) . "</td>";

                    echo "</tr>";
                }

                echo "</table>";

            } else {
                echo "<p>No Books Found!</p>";
            }

            $stmt->close();
        }

        $conn->close();

        ?>

    </div>

</body>

</html>