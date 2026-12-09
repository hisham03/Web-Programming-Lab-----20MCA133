<!DOCTYPE html>
<html>

<head>
    <title>Simple Web Application</title>

    <style>
        body {
            font-family: Arial;
            background-color: #e6f2ff;
            text-align: center;
            padding: 50px;
        }

        .container {
            background-color: white;
            width: 350px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }

        h2 {
            color: blue;
        }

        input {
            padding: 10px;
            width: 90%;
            margin: 10px 0;
        }

        button {
            background-color: blue;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: darkblue;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Student Registration</h2>

        <form method="POST" action="">
            <input type="text" name="name" placeholder="Enter Student Name" required>

            <input type="text" name="course" placeholder="Enter Course Name" required>

            <input type="email" name="email" placeholder="Enter Email" required>

            <br><br>

            <button type="submit" name="submit">
                Register
            </button>
        </form>

        <?php

        if (isset($_POST['submit'])) {

            $name = htmlspecialchars($_POST['name']);
            $course = htmlspecialchars($_POST['course']);
            $email = htmlspecialchars($_POST['email']);

            echo "<h3>Registration Successful!</h3>";

            echo "<p><b>Student Name:</b> $name</p>";
            echo "<p><b>Course:</b> $course</p>";
            echo "<p><b>Email:</b> $email</p>";
        }

        ?>

    </div>

</body>

</html>