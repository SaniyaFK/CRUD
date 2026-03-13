<?php

include 'connect.php';

$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];

/* PASSWORD ENCRYPTION */

$hashed_password=password_hash($password, PASSWORD_DEFAULT);

$sql="INSERT INTO users(name,email,password)
VALUES('$name','$email','$hashed_password')";

if(mysqli_query($conn,$sql))
{
echo "<script>
alert('User Registered Successfully!');
window.location.href='index.html';
</script>";
}
else
{
echo "Error: ".mysqli_error($conn);
}

?>