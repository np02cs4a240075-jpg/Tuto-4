<!DOCTYPE html>
<html>
<head>
    <title>Reverse a String</title>
</head>
<body>
    <form method="post">
        Enter a word: <input type="text" name="word" required>
        <input type="submit" value="Reverse">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $word = $_POST["word"];
        $reversed = "";

        // Loop from the last character to the first
        for ($i = strlen($word) - 1; $i >= 0; $i--) {
            $reversed .= $word[$i];
        }

        echo "<h3>Reversed Word: $reversed</h3>";
    }
    ?>
</body>
</html>