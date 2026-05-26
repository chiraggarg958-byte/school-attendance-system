<?php

include("db.php");

if($_SERVER["REQUEST_METHOD"]=="POST")
{

$date=date("Y-m-d");

foreach($_POST["status"] as $id=>$status)
{

$conn->query(

"INSERT INTO attendance
(student_id,attendance_date,status)

VALUES

('$id','$date','$status')"

);

}

}

$students=
$conn->query(

"SELECT * FROM students"

);

?>

<!DOCTYPE html>

<html>

<head>

<title>

Attendance

</title>

<link
rel="stylesheet"
href="style.css">

</head>

<body>

<div class="container">

<h1>

Mark Attendance

</h1>

<form method="POST">

<table>

<tr>

<th>ID</th>

<th>Name</th>

<th>Status</th>

</tr>

<?php

while(
$row=
$students->fetch_assoc()
)

{

?>

<tr>

<td>

<?=$row["student_id"]?>

</td>

<td>

<?=$row["name"]?>

</td>

<td>

<select
name="status[<?=$row["student_id"]?>]">

<option>

Present

</option>

<option>

Absent

</option>

</select>

</td>

</tr>

<?php

}

?>

</table>

<br>

<button>

Save Attendance

</button>

</form>

<br>

<a href="dashboard.php">

<button>

Back

</button>

</a>

</div>

</body>

</html>