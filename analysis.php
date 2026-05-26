<?php

include("db.php");

$query="

SELECT

s.student_id,
s.name,

COUNT(
CASE
WHEN a.status='Present'
THEN 1
END
)

*100.0/

COUNT(*)

AS percentage

FROM students s

LEFT JOIN attendance a

ON s.student_id=a.student_id

GROUP BY s.student_id

";

$result=$conn->query($query);

?>

<!DOCTYPE html>

<html>

<head>

<title>Analysis</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h1>Dropout Analysis</h1>

<table>

<tr>
<th>Student</th>
<th>Attendance %</th>
<th>Risk</th>
</tr>

<?php

while($row=$result->fetch_assoc())

{

$p=round($row["percentage"]);

if($p<75)

$risk="HIGH";

elseif($p<90)

$risk="MEDIUM";

else

$risk="LOW";

?>

<tr>

<td><?=$row["name"]?></td>

<td><?=$p?>%</td>

<td><?=$risk?></td>

</tr>

<?php

}

?>

</table>

<br>

<a href="report.php">

<button>

Export CSV

</button>

</a>

<br><br>

<a href="dashboard.php">

<button>

Back

</button>

</a>

</div>

</body>

</html>