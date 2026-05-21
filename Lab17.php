<!DOCTYPE html>
<html>
<body>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

Name:
<input type="text" name="name" required
value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
<br><br>

Email:
<input type="text" name="email" required
value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
<br><br>

Age:
<input type="number" name="age" required
value="<?php echo isset($_POST['age']) ? htmlspecialchars($_POST['age']) : ''; ?>">
<br><br>

Password:
<input type="password" name="password" required
value="<?php echo isset($_POST['password']) ? htmlspecialchars($_POST['password']) : ''; ?>">
<br><br>

Course:
<select name="course" required>
    <option value="Select Course"
    <?php if(isset($_POST['course']) && $_POST['course']=="Select Course") echo "selected"; ?>>
    Select Course</option>

    <option value="BSIT"
    <?php if(isset($_POST['course']) && $_POST['course']=="BSIT") echo "selected"; ?>>
    BSIT</option>

    <option value="BSOA"
    <?php if(isset($_POST['course']) && $_POST['course']=="BSOA") echo "selected"; ?>>
    BSOA</option>

    <option value="BSCS"
    <?php if(isset($_POST['course']) && $_POST['course']=="BSCS") echo "selected"; ?>>
    BSCS</option>
</select>

<br><br>

Hobbies: <br><br>
<input type="checkbox" name="hobbies[]" value="Reading"> Reading<br><br>
<input type="checkbox" name="hobbies[]" value="Gaming"> Gaming<br><br>
<input type="checkbox" name="hobbies[]" value="Sports"> Sports<br><br>
<input type="checkbox" name="hobbies[]" value="Music"> Music<br><br>
<input type="checkbox" name="hobbies[]" value="Traveling"> Traveling<br><br>
<input type="checkbox" name="hobbies[]" value="Cooking"> Cooking<br><br>
<input type="checkbox" name="hobbies[]" value="Dancing"> Dancing<br><br>

Gender:
<input type="radio" name="gender" value="Male" required
<?php if(isset($_POST['gender']) && $_POST['gender']=="Male") echo "checked"; ?>> Male

<input type="radio" name="gender" value="Female" required
<?php if(isset($_POST['gender']) && $_POST['gender']=="Female") echo "checked"; ?>> Female

<br><br>

Comment:
<textarea name="comment" rows="5" cols="40"><?php
echo isset($_POST['comment']) ? htmlspecialchars($_POST['comment']) : '';
?></textarea>

<br><br>

<input type="submit" value="Submit">
<input type="button" value="Reset" onclick="window.location.href=window.location.href;">

</form>

<?php

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = $_POST['email'];
    $age = $_POST['age'];
    if(empty($name)) {
        echo "Name is required";

    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email";

    } else {
        echo "<br><br>";
        echo "Name: " . htmlspecialchars($name) . "<br><br>";
        echo "Email: " . htmlspecialchars($email) . "<br><br>";
        echo "Age: " . htmlspecialchars($_POST['age']) . "<br><br>";
        echo "Password is hidden for security reasons. <br><br>";
        echo "Course: " . $_POST['course'] . "<br><br>";
        echo "Gender: " . $_POST['gender'] . "<br><br>";

          if(!empty($_POST['hobbies'])) {
            echo "Hobbies: " . implode(", ", $_POST['hobbies']) . "<br><br>";
        } else {
            echo "Hobbies: None<br><br>";
        }

        echo "Comment: " . htmlspecialchars($_POST['comment']);
    }
}
?>


</body>
</html>