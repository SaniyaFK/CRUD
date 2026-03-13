<?php
include 'connect.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Users</title>

<style>

table{
border-collapse:collapse;
margin:auto;
}

td,th{
border:1px solid black;
padding:10px;
}

</style>

</head>

<body>

<h2 align="center">User List</h2>

<input type="text" id="search" placeholder="Search user">

<div id="result">

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php

$result=mysqli_query($conn,"SELECT * FROM users");

while($row=mysqli_fetch_assoc($result))
{

echo "<tr>";

echo "<td>".$row['id']."</td>";
echo "<td>".$row['name']."</td>";
echo "<td>".$row['email']."</td>";

echo "<td>

<a href='update.php?id=".$row['id']."'>Edit</a>

<a href='delete.php?id=".$row['id']."'>Delete</a>

</td>";

echo "</tr>";

}

?>

</table>

</div>

<script>

document.getElementById("search").addEventListener("keyup",function(){

var value=this.value;

var xhr=new XMLHttpRequest();

xhr.open("GET","search.php?q="+value,true);

xhr.onload=function(){
document.getElementById("result").innerHTML=this.responseText;
};

xhr.send();

});

</script>

</body>
</html>