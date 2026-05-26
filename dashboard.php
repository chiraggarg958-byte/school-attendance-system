<?php

include("db.php");

$total=
$conn->query(
"SELECT COUNT(*) c FROM students"
)->fetch_assoc()["c"];

$avg=
$conn->query(
"

SELECT
ROUND(
AVG(attendance_percent)
)

c

FROM students

"

)->fetch_assoc()["c"];

$low=
$conn->query(

"

SELECT COUNT(*) c

FROM dropout_risk

WHERE risk_level='LOW'

"

)->fetch_assoc()["c"];

$medium=
$conn->query(

"

SELECT COUNT(*) c

FROM dropout_risk

WHERE risk_level='MEDIUM'

"

)->fetch_assoc()["c"];

$high=
$conn->query(
"

SELECT COUNT(*) c

FROM dropout_risk

WHERE risk_level='HIGH'

"

)->fetch_assoc()["c"];

$top=
$conn->query(

"

SELECT

name,
attendance_percent

FROM students

ORDER BY attendance_percent DESC

LIMIT 5

"

);

?>

<!DOCTYPE html>

<html>

<head>

<title>
EduTrack AI
</title>

<link
rel="stylesheet"
href="style.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="layout">

<div class="sidebar">

<h2>

🎓 EduTrack AI

</h2>

<a href="dashboard.php">
Dashboard
</a>

<a href="students.php">
Students
</a>

<a href="attendance.php">
Attendance
</a>

<a href="analysis.php">
Analytics
</a>

<a href="import.php">
Import
</a>

<a href="logout.php">
Logout
</a>

</div>

<div class="main">

<h1>

Attendance Intelligence Dashboard

</h1>

<div class="cards">

<div class="card">

<h3>

👨‍🎓 Students

</h3>

<h2>

<?=$total?>

</h2>

</div>

<div class="card">

<h3>

📈 Average

</h3>

<h2>

<?=$avg?>%

</h2>

</div>

<div class="card">

<h3>

⚠ High Risk

</h3>

<h2>

<?=$high?>

</h2>

</div>

</div>

<h2>

🏆 Attendance Leaderboard

</h2>

<table>

<tr>

<th>
Student
</th>

<th>
Attendance
</th>

</tr>

<?php

while(
$r=
$top
->fetch_assoc()
)

{

?>

<tr>

<td>

<?=$r["name"]?>

</td>

<td>

<?=$r["attendance_percent"]?>%

</td>

</tr>

<?php

}

?>

</table>

<div class="chart-grid">

<div class="chart-card">

<h2>

🥧 Risk Distribution

</h2>

<canvas
id="riskChart">

</canvas>

</div>

<div class="chart-card">

<h2>

📊 Attendance Trend

</h2>

<canvas
id="attendanceChart">

</canvas>

</div>

</div>

<h2>

🔥 Attendance Heatmap

</h2>

<div class="heat">

<div class="box high">
98%
</div>

<div class="box med">
82%
</div>

<div class="box low">
61%
</div>

<div class="box high">
95%
</div>

<div class="box med">
75%
</div>

</div>

<div class="notify">

⚠

<?=$high?>

students below safe attendance threshold

</div>

</div>

</div>

<script>

new Chart(

document
.getElementById(
"riskChart"
),

{

type:"doughnut",

data:{

labels:[

"Low",

"Medium",

"High"

],

datasets:[{

data:[

<?=$low?>,

<?=$medium?>,

<?=$high?>

]

}]

}

}

);

new Chart(

document
.getElementById(
"attendanceChart"
),

{

type:"bar",

data:{

labels:[

"Avg"

],

datasets:[{

data:[

<?=$avg?>

]

}]

}

}

);

</script>

</body>

</html>