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
 echo "Name:" . $_POST['name'];
 echo "<br><br>";
 echo "Email:". $_POST['email'];
}
?>

<?php
if(empty($_POST["name"])) {  echo "<br><br>";
 echo "Name is required";
 

}
?>

</body>
</html>

