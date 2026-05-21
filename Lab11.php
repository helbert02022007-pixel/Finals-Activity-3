<!DOCTYPE html>
<html>
<body>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
 Name: <input type="text" name="name"><br><br>

 Email: <input type="text" name="email"><br><br>

 Course:
    <select name="course">
        <option value="Select Course">Select Course</option>
        <option value="BSIT">BSIT</option>
        <option value="BSOA">BSOA</option>
        <option value="BSCS">BSCS</option>
    </select>
    <br><br>


 Gender:
    <input type="radio"name="gender" value="male"> Male
    <input type="radio"name="gender" value="female">Female

    <br><br>

Comment: <textarea name="comment" rows="5" cols="40"><?php echo isset($_POST['comment']) ? htmlspecialchars($_POST['comment']) : '';?></textarea>
   
<br><br>
    
 <input type="submit">
</form>

<?php
if(isset($_POST['name']) && isset($_POST['email'])) { echo "<br><br>";

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $comment = isset($_POST['comment']) ? htmlspecialchars($_POST['comment']) : '';

    if(empty($_POST["name"])) {

        echo "Name is required";

    } elseif(!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {

        echo "Invalid email";

    } else {

        echo "Name: " . $name;
        echo "<br><br>";
        echo "Email: " . $email;
        echo "<br><br>";
        echo "Course: " . $_POST['course'];
        echo "<br><br>";
        echo "Gender: " . $_POST['gender'];
        echo "<br><br>";
        echo "Comment: " . $comment;


    }
}
?>

</body>
</html>

<br><br>
<br><br>
/*
It is safer because htmlspecialchars($_SERVER["PHP_SELF"]) prevents XSS attacks by converting special characters into safe text.
This helps protect the form from harmful scripts and makes the form submission more secure.
*/