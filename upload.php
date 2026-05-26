<?php

require 'vendor/autoload.php';

include("db.php");

use PhpOffice\PhpSpreadsheet\IOFactory;

$count=0;

if(isset($_FILES["excel"]))
{

$file=$_FILES["excel"]["tmp_name"];

$spreadsheet=
IOFactory::load($file);

$rows=
$spreadsheet
->getActiveSheet()
->toArray();

foreach($rows as $i=>$row)
{

if($i<2)
continue;

/*

Adjust columns if required

*/

$usn=
trim(
$row[0]
?? ''
);

$name=
trim(
$row[1]
?? ''
);

$total=
is_numeric(
$row[4]
)
?
$row[4]
:
0;

$attended=
is_numeric(
$row[5]
)
?
$row[5]
:
0;

$percent=
is_numeric(
$row[6]
)
?
$row[6]
:
0;

/* Skip invalid rows */

if(
empty($name)
)
continue;

if(
strtolower($name)
=="student name"
)
continue;

if(
preg_match(
'/^(BCS|BBOC|BUHK)/',
$name
)
)
continue;

/* Avoid duplicates */

$exists=
$conn
->query(

"

SELECT *

FROM students

WHERE usn='$usn'

"

);

if(
$exists->num_rows
>0
)
continue;

/* Insert */

$conn
->query(

"

INSERT INTO students(

usn,
name,
section,
age,
parent_contact,
total_classes,
attended_classes,
attendance_percent

)

VALUES(

'$usn',

'$name',

'IV L',

20,

'NA',

$total,

$attended,

$percent

)

"

);

/* Risk */

if($percent<75)

$risk="HIGH";

elseif($percent<90)

$risk="MEDIUM";

else

$risk="LOW";

$conn
->query(

"

INSERT INTO dropout_risk(

student_id,

attendance_percentage,

risk_level

)

VALUES(

LAST_INSERT_ID(),

$percent,

'$risk'

)

"

);

$count++;

}

echo "

<div
style='padding:60px'>

<h1>

Imported

$count

Students

</h1>

<a href='students.php'>

Open Dashboard

</a>

</div>

";

}

?>