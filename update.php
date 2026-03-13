<?php
include 'connect.php';

$id=$_GET['id'];

$result=mysqli_query($conn,"SELECT * FROM users WHERE id=$id");

$row=mysqli_fetch_assoc($result);

?>

<form method="POST">

<input type="text" name="name" value="<?php echo $row['name']; ?>">

<input type="email" name="email" value="<?php echo $row['email']; ?>">

<button name="update">Update</button>

</form>

<?php

if(isset($_POST['update']))
{

$name=$_POST['name'];
$email=$_POST['email'];

mysqli_query($conn,"UPDATE users SET name='$name',email='$email' WHERE id=$id");

header("Location: display.php");

}

?>