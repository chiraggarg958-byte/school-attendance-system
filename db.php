<?php

$conn = new mysqli(
"localhost",
"root",
"",
"school_attendance"
);

if($conn->connect_error)
{
die("Connection Failed");
}

?>