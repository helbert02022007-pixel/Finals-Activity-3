<!DOCTYPE html>
<html>
<body>

<h2>GET Method</h2>

<form method="get" action="">
    Name: <input type="text" name="name">
    <input type="submit" value="Submit GET">
</form>

<?php
if(isset($_GET['name'])) {
    echo "GET Output: Hi, " . htmlspecialchars($_GET['name']) . "<br><br>";
}
?>

<hr>

<h2>POST Method</h2>

<form method="post" action="">
    Name: <input type="text" name="pname">
    <input type="submit" value="Submit POST">
</form>

<?php
if(isset($_POST['pname'])) {
echo "POST Output: Hi, " . htmlspecialchars($_POST['pname']);
}
?>

</body>
</html>