<?php
$aa=$_POST['a'];
$bb=$_POST['b'];

if ($aa==""||$bb=="")
{
echo"Please fill all";
echo"<a href='del.php'>Click here to go back></a>";

}
else
{
mysql_connect("localhost","root","");
mysql_select_db("summarcamp");
$query="SELECT * FROM netcamp WHERE name='$aa' AND email='$bb'";
$result=mysql_query($query);
$count=mysql_num_rows($result);

if($count==0)
{
$query1="DELETE FROM netcamp WHERE name='$aa' AND email='$bb'";
mysql_query($query1);
echo"database updated";
echo"<a href='del.php'>click here to go back</a>";
}
else
{
echo"User already exist";
echo"<a href='del.php'>click here to go back</a>";
}

}


?>