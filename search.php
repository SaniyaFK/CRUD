<?php
include 'connect.php';

$q=$_GET['q'];

$sql="SELECT * FROM users WHERE name LIKE '%$q%'";

$result=mysqli_query($conn,$sql);

echo "<table border='1'>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
</tr>";

while($row=mysqli_fetch_assoc($result))
{

echo "<tr>";

echo "<td>".$row['id']."</td>";
echo "<td>".$row['name']."</td>";
echo "<td>".$row['email']."</td>";

echo "</tr>";

}

echo "</table>";
?>