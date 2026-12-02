<!DOCTYPE html>
<html>
<head>
<title>Student Registraion Form</title>
</head>
<body>
<h1>STUDENT REGISTRAION FORM</h1>
<form method="POST" action="">
<label>name:</label>
<input type="text" name="name" maxlength="30"
minlength="3" required>
<br><br>
<label>email:</label>
<input type="email" name="email" required>
<br><br>
<label>password:</label>
<input type="password"
name="password" required>
<br><br>
<label>confirm password:</label>
<input type="password"
name="confirm" required>
<br><br>
<label>age:</label>
<input type="number"
name="age" min=1 max=120 required>
<br><br>
<label>phone:</label>
<input type="tel"
name="phone"maxlength="10"
pattern="[0-9]{10}" required>
<br><br>
<input type="submit"
name="submit"
value="register">
<input type="reset"
value="Clear">
</form>
<?php
if(isset($_POST["submit"]))
{
$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];
$confirm=$_POST['confirm'];
$age=$_POST['age'];
$phone=$_POST['phone'];
if(empty($name)||
empty($email)||
empty($password)||
empty($age)||empty($phone))
{
echo"All fields are required";
}
elseif(!preg_match("/^[a-zA-Z]
{3,30}$/",$name))
{
echo"Name must contain only letters(3-30 characters)";
}
elseif(!filter_var($email,
FILTER_VALIDATE_EMAIL))
{
echo"invalid email address";
}
elseif(strlen($password)<6)
{
echo"password must contain at least 6 characters";
}
elseif($password!=$confirm)
{
echo"passwords do not match";
}
elseif(!preg_match("/^[0-9]+$/",$age))
{
echo"Age must contain only numbers";
}
elseif(!preg_match("/^[0-9]{10}$/",$phone))
{
echo"Enter a valid 10-digit phone number";
}
else
{
echo"Registraion successfull!";
}
}
?>
</body>
</html>
