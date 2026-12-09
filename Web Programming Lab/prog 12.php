<!DOCTYPE html>
<html>

<head>
    <title>PHP Registration Form</title>
</head>

<body>

    <h1>Registration Form</h1>

    <?php
    $name = "";
    $email = "";
    $phone = "";
    $password = "";
    $address = "";
    $message = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $name = trim($_POST["name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $password = $_POST["password"] ?? "";
        $gender = $_POST["gender"] ?? "";
        $course = $_POST["course"] ?? "";
        $address = trim($_POST["address"] ?? "");

        // Validate name
        if (empty($name)) {
            $message = "Please enter your name.";
        }

        // Validate email
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Please enter a valid email address.";
        }

        // Validate phone
        elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
            $message = "Phone number must contain exactly 10 digits.";
        }

        // Validate password
        elseif (strlen($password) < 6) {
            $message = "Password must contain at least 6 characters.";
        }

        // Validate gender
        elseif (!in_array($gender, ["Male", "Female", "Other"])) {
            $message = "Please select your gender.";
        }

        // Validate course
        elseif (!in_array($course, ["BCA", "B.Tech", "MCA", "M.Tech"])) {
            $message = "Please select a course.";
        }

        // Validate address
        elseif (empty($address)) {
            $message = "Please enter your address.";
        } else {
            $message = "Registration successful!";
        }
    }
    ?>

    <form method="post" action="">

        <label>Full Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
        <br><br>

        <label>Email:</label>
        <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <br><br>

        <label>Phone Number:</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
        <br><br>

        <label>Password:</label>
        <input type="password" name="password">
        <br><br>

        <label>Gender:</label>

        <input type="radio" name="gender" value="Male"> Male
        <input type="radio" name="gender" value="Female"> Female
        <input type="radio" name="gender" value="Other"> Other

        <br><br>

        <label>Course:</label>

        <select name="course">
            <option value="">--Select Course--</option>
            <option value="BCA">BCA</option>
            <option value="B.Tech">B.Tech</option>
            <option value="MCA">MCA</option>
            <option value="M.Tech">M.Tech</option>
        </select>

        <br><br>

        <label>Address:</label>
        <br>

        <textarea name="address" rows="4" cols="40"><?php
        echo htmlspecialchars($address);
        ?></textarea>

        <br><br>

        <input type="submit" value="Register">
        <input type="reset" value="Clear">

    </form>

    <h3><?php echo htmlspecialchars($message); ?></h3>

</body>

</html>