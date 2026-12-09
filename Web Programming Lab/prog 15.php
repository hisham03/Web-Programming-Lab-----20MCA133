<!DOCTYPE html>
<html>

<head>
    <title>Indian Cricket Players</title>
</head>

<body>

    <h2>Indian Cricket Players</h2>

    <?php

    // Store player names in an array
    $players = array(
        "Rohit Sharma",
        "Virat Kohli",
        "Shubman Gill",
        "KL Rahul",
        "Ravindra Jadeja",
        "Jasprit Bumrah"
    );

    // Display the array in an HTML table
    echo "<table border='1' cellpadding='10'>";

    echo "<tr>";
    echo "<th>Sl. No.</th>";
    echo "<th>Player Name</th>";
    echo "</tr>";

    $i = 1;

    foreach ($players as $player) {
        echo "<tr>";
        echo "<td>$i</td>";
        echo "<td>$player</td>";
        echo "</tr>";

        $i++;
    }

    echo "</table>";

    ?>

</body>

</html>