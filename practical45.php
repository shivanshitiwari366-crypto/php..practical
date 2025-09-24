<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Online Quiz</title>
</head>
<body>
    <h2>Online Quiz</h2>

    <form method="POST">
        <!-- Question 1 -->
        <p>1. Which language is used for web development?</p>
        <input type="radio" name="q1" value="PHP" required> PHP <br>
        <input type="radio" name="q1" value="C++"> C++ <br>
        <input type="radio" name="q1" value="Java"> Java <br>

        <!-- Question 2 -->
        <p>2. Which symbol is used for comments in PHP?</p>
        <input type="radio" name="q2" value="//" required> // <br>
        <input type="radio" name="q2" value="/* /"> / */ <br>
        <input type="radio" name="q2" value="#"> # <br>

        <!-- Question 3 -->
        <p>3. Which of the following is a JavaScript framework?</p>
        <input type="radio" name="q3" value="React" required> React <br>
        <input type="radio" name="q3" value="Laravel"> Laravel <br>
        <input type="radio" name="q3" value="Django"> Django <br><br>

        <input type="submit" value="Submit Quiz">
    </form>

    <hr>

    <?php
    if (isset($_POST['q1']) && isset($_POST['q2']) && isset($_POST['q3'])) {
        $score = 0;

        // Correct answers
        if ($_POST['q1'] == "PHP") $score++;
        if ($_POST['q2'] == "//") $score++;
        if ($_POST['q3'] == "React") $score++;

        echo "<h3>Your Score: $score / 3</h3>";
    }
    ?>
</body>
</html>
