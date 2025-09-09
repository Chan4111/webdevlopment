<html>
<body>
<center>
<script>
function validateForm() {
  var x = document.forms["myForm"]["a"].value;
  if (x == "") {
    alert("Name must be filled out");
    return false;
  }
  else if(document.forms["myForm"]["c"].value.length <6){
	alert("Password too short!!");
	return false;
}
 else if(document.forms["myForm"]["d"].value.length <10){
	alert("valid phone number!!");
	return false;
}
}
</script>

<form name="myForm" action="register.php" onsubmit="return validateForm()" method="POST">

<b>Registration Page</b><br><br>
Name      : <input type="text" name="a" size="30" ><br><br>
Email     : <input type="email" name="b" size="30" ><br><br>
Password : <input type="password" name="c" size="30" ><br><br>
Phone no. : <input type="number" name="d" size="10" ><br><br>
<input type="submit" value="Submit"><br><br>
<input type="reset" value="Reset"><br><br>
</form>
</center>
</body>
</html>