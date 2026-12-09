<!DOCTYPE html>
<html>

<head>
    <title>Application Server Testing</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
            text-align: center;
        }

        .container {
            background: white;
            width: 400px;
            margin: 50px auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }

        h2 {
            color: blue;
        }

        .success {
            color: green;
            font-weight: bold;
        }

        .error {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Application Server Testing</h2>

        <?php

        // Check PHP execution
        echo "<p class='success'>";
        echo "PHP Application is Running Successfully!";
        echo "</p>";

        // Check server information
        echo "<h3>Server Information</h3>";

        echo "Server Name: " .
            htmlspecialchars($_SERVER['SERVER_NAME']) . "<br><br>";

        echo "PHP Version: " . phpversion() . "<br><br>";

        // Check database connection
        $conn = new mysqli("localhost", "root", "", "student_db");

        if ($conn->connect_error) {
            echo "<p class='error'>";
            echo "Database Connection Failed!";
            echo "</p>";
        } else {
            echo "<p class='success'>";
            echo "Database Connected Successfully!";
            echo "</p>";
        }

        $conn->close();

        ?>

    </div>

</body>

</html>