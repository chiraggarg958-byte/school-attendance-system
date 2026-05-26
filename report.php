<?php

include("db.php");

/* CSV download */

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=attendance_report.csv");

$output=fopen("php://output","w");

/* Column names */

fputcsv(
$output,
[
"Student ID",
"Present Count"
]
);

/* Fetch data */

$result=$conn->query(

"

SELECT

student_id,

COUNT(
CASE
WHEN status='Present'
THEN 1
END
)

AS attendance

FROM attendance

GROUP BY student_id

"

);

/* Write rows */

while(
$row=
$result->fetch_assoc()
)
{
fputcsv(
$output,
$row
);
}

fclose($output);

exit();

?>