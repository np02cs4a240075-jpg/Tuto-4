<!DOCTYPE html>
<html>
<head>
    <title>User Info Preview</title>
</head>
<body>
    <form method="post">
        Name: <input type="text" name="name" required><br><br>
        Age: <input type="number" name="age" min="1" required><br><br>
        Favorite Programming Language:
        <select name="language" required>
            <option value="">--Select--</option>
            <option value="PHP">PHP</option>
            <option value="JavaScript">JavaScript</option>
            <option value="Python">Python</option>
            <option value="Java">Java</option>
        </select><br><br>
        <input type="submit" value="Preview Info">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = trim($_POST["name"]);
        $age = $_POST["age"];
        $language = $_POST["language"];

        // Basic validation
        if ($name !== "" && $age > 0 && $language !== "") {
            echo "<h3>Preview:</h3>";
            echo "Hello, <strong>$name</strong>!<br>";
            echo "You are <strong>$age</strong> years old.<br>";
            echo "Your favorite programming language is <strong>$language</strong>.";
        } else {
            echo "<p style='color:red;'>Please fill out all fields correctly.</p>";
        }
    }
    ?>
</body>
</html>