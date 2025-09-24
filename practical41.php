<?php
// Check if form is submitted
if (isset($_POST['username']) &&
isset($_POST['password'])) {

    //Get form values
    $username = $_POST['username'];
     $password = $_POST['password'];

     //if check credentials
     if($username === "admin" &&
     $password === "12345")
     echo "<h3>Login Successful! </h3>";
}else {
    echo"<h3> Invalid credentials</h3>;
}
}else {
    echo "<h3> Please submit the form first. </h3>;
}
?>