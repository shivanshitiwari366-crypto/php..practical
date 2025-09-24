
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Feedback Form</title>
</head>
<body>
    <h2>Feedback Form</h2>
    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Message:</label><br>
        <textarea name="message" rows="5" cols="30" required></textarea><br><br>

        <input type="submit" name="submit" value="Submit Feedback">
    </form>

    <?php
    // Check if form is submitted
    if (isset($_POST['submit'])) {
        $name = urlencode($_POST['name']); // encode for URL safety
        // Redirect to thankyou.php with name in query string
        header("Location: thankyou.php?name=$name");
        exit();
    }
    ?>
</body>
</html>