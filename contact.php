<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contact Form</title>
</head>
<body>
    <h2>Contact Form</h2>
    <form method="GET" action="thankyou.php">
        <label>Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Subject:</label>
        <input type="text" name="subject" required><br><br>

        <label>Message:</label><br>
        <textarea name="message" rows="5" cols="30" required></textarea><br><br>

        <input type="submit" value="Send">
    </form>
</body>
</html>