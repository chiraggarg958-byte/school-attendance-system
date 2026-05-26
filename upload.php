<?php

require 'vendor/autoload.php';

include("db.php");

use PhpOffice\PhpSpreadsheet\IOFactory;

$count=0;

if(isset($_FILES["excel"]))
{

$file=$_FILES["excel"]["tmp_name"];

$data=
IOFactory::load($file)
->getActiveSheet()
->toArray();

$added=[];

foreach($data as $row)
{

$name=
trim($row[1]??'');

/* skip empty */

if(empty($name))
continue;

/* skip headings */

if(
strtolower($name)
=="student name"
)
continue;

/* skip subject rows */

if(
strtolower($name)
=="subject code"
)
continue;

/* skip subject codes */

if(
preg_match(
'/^(BCS|BBOC|BUHK)/i',
$name
)
)
continue;

/* remove duplicates */

$key=
strtolower($name);

if(
isset($added[$key])
)
continue;

$added[$key]=true;

$conn->query(

"

INSERT INTO students(

name,
age

)

VALUES(

'$name',
20

)

"

);

$count++;

}

echo

"

<h1>

Imported

$count

Students

</h1>

<a href='students.php'>

Open Students

</a>

";

}

?>