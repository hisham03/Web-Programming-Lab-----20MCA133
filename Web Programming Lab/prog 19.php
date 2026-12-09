<!DOCTYPE html>
<html>

<head>
    <title>Airline Reservation System</title>

    <style>
        body {
            font-family: Arial;
            background-color: #eaf2f8;
            text-align: center;
        }

        .container {
            width: 400px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }

        h2 {
            color: navy;
        }

        input,
        select {
            width: 90%;
            padding: 10px;
            margin: 10px;
        }

        button {
            background-color: navy;
            color: white;
            padding: 12px 25px;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: blue;
        }

        .result {
            background: #d4edda;
            padding: 15px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Airline Reservation System</h2>

        <form method="POST">

            <input type="text" name="passenger" placeholder="Passenger Name" required>

            <input type="number" name="age" placeholder="Passenger Age" min="1" required>

            <select name="source" required>
                <option value="">Select Source</option>
                <option value="Kochi">Kochi</option>
                <option value="Delhi">Delhi</option>
                <option value="Mumbai">Mumbai</option>
                <option value="Chennai">Chennai</option>
            </select>

            <select name="destination" required>
                <option value="">Select Destination</option>
                <option value="Delhi">Delhi</option>
                <option value="Kochi">Kochi</option>
                <option value="Mumbai">Mumbai</option>
                <option value="Chennai">Chennai</option>
            </select>

            <input type="date" name="travel_date" min="<?php echo date('Y-m-d'); ?>" required>

            <select name="class" required>
                <option value="">Select Class</option>
                <option value="Economy">Economy</option>
                <option value="Business">Business</option>
                <option value="First Class">First Class</option>
            </select>

            <br>

            <button type="submit" name="book">
                Book Ticket
            </button>

        </form>

        <?php

        if (isset($_POST['book'])) {

            $passenger = htmlspecialchars($_POST['passenger']);
            $age = (int) $_POST['age'];
            $source = $_POST['source'];
            $destination = $_POST['destination'];
            $date = $_POST['travel_date'];
            $class = $_POST['class'];

            if ($source == $destination) {
                echo "<p style='color:red;'>Source and destination cannot be the same!</p>";
            } else {
                echo "<div class='result'>";

                echo "<h3>Ticket Booked Successfully!</h3>";

                echo "<p><b>Passenger:</b> $passenger</p>";
                echo "<p><b>Age:</b> $age</p>";
                echo "<p><b>From:</b> " . htmlspecialchars($source) . "</p>";
                echo "<p><b>To:</b> " . htmlspecialchars($destination) . "</p>";
                echo "<p><b>Travel Date:</b> " . htmlspecialchars($date) . "</p>";
                echo "<p><b>Class:</b> " . htmlspecialchars($class) . "</p>";

                echo "<p><b>Status:</b> Confirmed (Demo)</p>";

                echo "</div>";
            }
        }

        ?>

    </div>

</body>

</html>