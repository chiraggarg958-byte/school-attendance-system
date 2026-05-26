<?php

include("db.php");

if($_SERVER["REQUEST_METHOD"]=="POST")
{

$name=$_POST["name"];

$class=$_POST["class"];

$age=$_POST["age"];

$parent=$_POST["parent"];

$photo="";

if(
!empty(
$_FILES["photo"]["name"]
)
)
{

$file=

time()

.

"_"

.

$_FILES["photo"]["name"];

move_uploaded_file(

$_FILES["photo"]["tmp_name"],

"uploads/".$file

);

$photo=
"uploads/".$file;

}

$conn
->query(

"

INSERT INTO students

(

name,
class,
age,
parent_contact,
photo

)

VALUES

(

'$name',

'$class',

'$age',

'$parent',

'$photo'

)

"

);

}

$result=
$conn->query(
"SELECT * FROM students"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>

Students

</title>

<link
rel="stylesheet"
href="style.css">

</head>

<body>

<div class="container">

<h1>

Student Enrollment Dashboard

</h1>

<div class="filters">

<input

id="search"

placeholder="🔍 Search Student"

onkeyup="filterStudents()"

>

<select
id="risk"

onchange="filterStudents()">

<option value="">
All Risk
</option>

<option>
HIGH
</option>

<option>
MEDIUM
</option>

<option>
LOW
</option>

</select>

<select

id="attendance"

onchange="filterStudents()">

<option value="">
Attendance %
</option>

<option value="90">
90+
</option>

<option value="75">
75+
</option>

<option value="50">
50+
</option>

</select>

</div>

<form

method="POST"

enctype="multipart/form-data">

<div class="grid">

<input
name="name"
placeholder="Student Name"
required>

<select name="class" required>

<option value="">
Select Class
</option>

<option>1</option>
<option>2</option>
<option>3</option>
<option>4</option>
<option>5</option>
<option>6</option>
<option>7</option>
<option>8</option>
<option>9</option>
<option>10</option>

</select>

<select
name="age"
required>

<option value="">
Select Age
</option>

<?php

for($i=5;$i<=18;$i++)
{

echo
"<option value='$i'>
$i Years
</option>";

}

?>

</select>

<input
name="parent"
placeholder="Parent Contact"
required>

<input

type="file"

name="photo"

accept="image/*"

>

</div>

<button>

＋ Add Student

</button>

</form>

<br>

<table id="studentTable">

<tr>

<th>ID</th>

<th>Name</th>

<th>Class</th>

<th>Age</th>

</tr>

<tbody>

<?php

while(
$row=
$result->fetch_assoc()
)

{

echo "<tr data-risk='".(($row['risk_level'] ?? 'MEDIUM'))."' data-att='".(($row['attendance_percent'] ?? 0))."'>";

echo "

<td>

".$row["student_id"]."

</td>

<td>

<a href=\"profile.php?id=".$row["student_id"]."\">

".$row["name"]."

</a>

</td>

<td>

".$row["class"]."

</td>

<td>

".$row["age"]."

</td>

</tr>

";

}

?>

</tbody>

</table>

<br>

<a href="dashboard.php">

<button>

Back

</button>

</a>

</div>

<script>

function filterStudents()

{

let search=

document

.getElementById(

"search"

)

.value

.toLowerCase();

let risk=

document

.getElementById(

"risk"

)

.value;

let att=

document

.getElementById(

"attendance"

)

.value;

let rows=

document

.querySelectorAll(

"#studentTable tbody tr"

);

rows.forEach(

r=>{

let txt=

r

.innerText

.toLowerCase();

let rr=

r.dataset.risk;

let aa=

parseFloat(

r.dataset.att

||0

);

let ok=

txt.includes(search)

&&

(

!risk

||

rr===risk

)

&&

(

!att

||

aa>=att

);

r.style.display=

ok

?

""

:

"none";

}

);

}

</script>

</body>

</html>