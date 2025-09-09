<?php
$x=$_POST['b'];
$y=$_POST['c'];

mysql_connect("localhost","root","");
mysql_select_db("rkgit");

$query="DELETE FROM netcamp  WHERE email='$x' AND password='$y'";
mysql_query($query);

echo"Delete updated";


?>