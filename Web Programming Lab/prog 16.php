<!DOCTYPE html>
<html>

<head>
    <title>Student Details</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
            text-align: center;
        }

        h2 {
            color: blue;
        }

        table {
            margin: auto;
            border-collapse: collapse;
            width: 70%;
            background-color: white;
        }

        th,
        td {
            border: 1px solid black;
            padding: 12px;
        }

        th {
            background-color: #333;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #ddd;
        }
    </style>
</head>

<body>

    <h2>Student Details</h2>

    <?php

    // Database connection
    $conn = new mysqli("localhost", "root", "", "student_db");

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Retrieve data
    $sql = "SELECT * FROM students";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        echo "<table>";

        echo "<tr>
            <th>ID</th>
            <th>Name</th>
            <th>Course</th>
            <th>Mark</th>
          </tr>";

        // Display records
        while ($row = $result->fetch_assoc()) {

            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['course']) . "</td>";
            echo "<td>" . htmlspecialchars($row['mark']) . "</td>";
            echo "</tr>";
        }

        echo "</table>";

    } else {
        echo "No records found";
    }

    // Close connection
    $conn->close();

    ?>

</body>

</html>