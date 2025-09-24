<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Thank You</title>
</head>
<body>
    <?php
    if (isset($_GET['name'])) {
        $name = htmlspecialchars($_GET['name']); // Safe output
        echo "<h2>Thank you $name, we will contact you soon!</h2>";
    } else {
        echo "<h2>Thank you, we will contact you soon!</h2>";
    }
    ?>
</body>
</html>