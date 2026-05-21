<!DOCTYPE html>
<html>
<body>

<form method="post" action="">
 Name: <input type="text" name="name"><br><br>

 Email: <input type="text" name="email"><br><br>

 Course:
    <select name="course">
        <option value="BSIT">BSIT</option>
        <option value="BSOA">BSOA</option>
        <option value="BSCS">BSCS</option>
    </select>
    <br><br>


 Gender:
    <input type="radio"name="gender" value="male"> Male
    <input type="radio"name="gender" value="female">Female
    
    
 <input type="submit">
</form>

<?php
if(isset($_POST['name']) && isset($_POST['email'])) { echo "<br><br>";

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