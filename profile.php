<?php

include("db.php");

$id=
$_GET["id"];

$query=

"

SELECT

s.*,

d.risk_level

FROM students s

LEFT JOIN
dropout_risk d

ON

s.student_id=
d.student_id

WHERE

s.student_id=$id

";

$result=
$conn
->query(
$query
);

$student=
$result
->fetch_assoc();

?>

<!DOCTYPE html>

<html>

<head>

<link
rel="stylesheet"
href="style.css">

<title>

Profile

</title>

</head>

<body>

<div class="container">

<div class="profile">

<?php

if(
!empty(
$student["photo"]
)
)

{

?>

<img

class="avatar"

src=

"<?=$student["photo"]?>"

>

<?php

}

else

{

?>

<div class="avatar">

<?=

substr(
$student["name"],
0,
1
)

?>

</div>

<?php

}

?>

<div>

<h1>

<?=$student["name"]?>

</h1>

<p>

🆔

<?=$student["usn"]?>

</p>

<p>

📚

<?=$student["section"]?>

</p>

</div>

</div>

<div class="cards">

<div class="card">

Attendance

<h2>

<?=$student["attendance_percent"]?>%

</h2>

</div>

<div class="card">

Risk

<h2>

<?=$student["risk_level"]?>

</h2>

</div>

<div class="card">

Classes

<h2>

<?=$student["attended_classes"]?>

/

<?=$student["total_classes"]?>

</h2>

</div>

</div>

<br>

<a
href="students.php">

<button>

← Back

</button>

</a>

</div>

</body>

</html>