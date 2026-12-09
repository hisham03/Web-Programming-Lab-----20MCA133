<!DOCTYPE html>
<html>

<head>
    <title>Electricity Bill</title>
</head>

<body>

    <h1>Electricity Bill Calculator</h1>

    <form method="post">

        <label>Enter Units Consumed:</label>

        <input type="number" name="units" min="0" required>

        <br><br>

        <input type="submit" name="calculate" value="Calculate Bill">

    </form>

    <?php

    if (isset($_POST["calculate"])) {

        $units = $_POST["units"];
        $bill = 0;

        if ($units <= 100) {

            $bill = $units * 3;

        } elseif ($units <= 200) {

            $bill = (100 * 3) + (($units - 100) * 5);

        } elseif ($units <= 300) {

            $bill = (100 * 3) +
                (100 * 5) +
                (($units - 200) * 7);

        } else {

            $bill = (100 * 3) +
                (100 * 5) +
                (100 * 7) +
                (($units - 300) * 10);
        }

        echo "<h2>Electricity Bill</h2>";

        echo "Units Consumed: " . $units . "<br>";

        echo "Total Bill: ₹" . $bill;
    }

    ?>

</body>

</html>