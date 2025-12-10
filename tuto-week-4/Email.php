<!DOCTYPE html>
<html>
<head>
    <title>Manual Email Check</title>
</head>
<body>
    <form method="post">
        Enter your email: <input type="text" name="email" required>
        <input type="submit" value="Check Email">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = trim($_POST["email"]);

        // Manual check: must contain "@" and "."
        if (strpos($email, "@") !== false && strpos($email, ".") !== false) {
            echo "<p style='color:green;'>Valid email format!</p>";
        } else {
            echo "<p style='color:red;'>Invalid email format. '@' and '.' required.</p>";
        }
    }
    ?>
</body>
</html>