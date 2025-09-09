<?php
$aa=$_POST['a'];
$bb=$_POST['b'];
$cc=$_POST['c'];

if($aa==""||$bb=""||$cc=="")
{
echo"please fill all";
echo"<a href='up.php'>Click here to go back</a>";

}
else
{
mysql_connect("localhost","root","");
mysql_select_db("summarcamp");
$query="SELECT * FROM  netcamp  WHERE name='$aa' AND email='$bb'";
$result=mysql_query($query);
$count=mysql_num_rows($result);
}
if
{
echo"Mismatch";
echo"<a href='up.php'>Click here to go back</a>";
}
else
{
$query1="UPDATE netcamp SET phone='$cc' WHERE name='$aa' AND email='$bb'";
mysql_query($query1);
echo"Database Updated";
echo"<a href='up.php'>Click here to go back</a>";
}




?>