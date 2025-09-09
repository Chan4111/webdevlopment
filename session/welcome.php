<?php
session_start();
If(isset($_SESSION['name']))
{
echo"YOU ARE SUCCESSFULLY LOGGED IN DEAR.";
echo$_SESSION['name'];
echo"<a href='logout.php'>LOGOUT</a>";

}
else
{
header("location:form.php");

}



?>