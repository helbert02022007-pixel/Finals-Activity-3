<!DOCTYPE html>
<html>
<body>

<form method="post" action="">
 Name: <input type="text" name="name"><br><br>
 Email: <input type="text" name="email"><br><br>
 <input type="submit">
</form>

<?php
if(isset($_POST['name']) && isset($_POST['email'])) {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);

    if(empty($_POST["name"])) {

        echo "Name is required";

    } elseif(!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {

        echo "Invalid email";

    } else {

        echo "Name: " . $name;
        echo "<br><br>";
        echo "Email: " . $email;

    }
}
?>

</body>
</html>