<!DOCTYPE html>
<html>
<head>
    <title>Password Validator</title>
</head>
<body>
    <form method="post">
        Enter Password: <input type="password" name="password" required>
        <input type="submit" value="Validate">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $password = $_POST["password"];
        $errors = [];

        // Rule 1: Minimum 8 characters
        if (strlen($password) < 8) {
            $errors[] = "Password must be at least 8 characters long.";
        }

        // Rule 2: At least one number
        if (!preg_match("/[0-9]/", $password)) {
            $errors[] = "Password must include at least one number.";
        }

        // Rule 3: At least one special character
        if (!preg_match("/[\W]/", $password)) {
            $errors[] = "Password must include at least one special character.";
        }

        // Show results
        if (empty($errors)) {
            echo "<p style='color:green;'>Password is valid!</p>";
        } else {
            echo "<ul style='color:red;'>";
            foreach ($errors as $error) {
                echo "<li>$error</li>";
            }
            echo "</ul>";
        }
    }
    ?>
</body>
</html>