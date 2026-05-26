<?php
session_start();

if($_SERVER["REQUEST_METHOD"]=="POST")
{
$username=$_POST["username"];
$password=$_POST["password"];

if(
$username=="admin"
&&
$password=="admin123"
)
{
$_SESSION["user"]=$username;

header(
"Location: dashboard.php"
);

exit();
}

else
{
$error="Invalid Credentials";
}
}

?>

<!DOCTYPE html>

<html>

<head>

<title>Login</title>

<link
rel="stylesheet"
href="style.css">

</head>

<body>

<div class="login-box">

<h1>School Attendance System</h1>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button>
Login
</button>

</form>

<?php

if(isset($error))
{
echo
"<p>$error</p>";
}

?>

</div>

</body>

</html>