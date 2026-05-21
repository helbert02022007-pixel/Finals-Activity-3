<!DOCTYPE html>
<html>
<body>

<?php

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);

    if(empty($name)) {
        echo "Name is required";

    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email";

    } else {
        echo "Data Received Successfully!<br><br>";
        echo "Name: " . $name . "<br>";
        echo "Email: " . $email;
    }

} else {
    echo "No data submitted.";
}

?>

</body>
</html>