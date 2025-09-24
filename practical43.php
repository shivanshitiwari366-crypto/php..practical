<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Favorite Language</title>
</head>
<body>
    <h2>Which is your favorite programming language?</h2>
    <form method="POST">
        <input type="radio" name="language" value="PHP" required> PHP <br>
        <input type="radio" name="language" value="JavaScript"> JavaScript <br>
        <input type="radio" name="language" value="Python"> Python <br><br>

        <input type="submit" value="Submit">
    </form>

    <hr>

    <?php
    // Check if form is submitted
    if (isset($_POST['language'])) {
        $choice = $_POST['language'];
        echo "<h3>You selected: $choice</h3>";
    }
    ?>
</body>
</html