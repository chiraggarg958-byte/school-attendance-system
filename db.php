<?php

$conn = new mysqli(
    getenv("MYSQLHOST"),
    getenv("MYSQLUSER"),
    getenv("MYSQLPASSWORD"),
    getenv("MYSQLDATABASE"),
    (int)getenv("MYSQLPORT")
);

if($conn->connect_error)
{
    die(
        "Database Connection Failed: "
        .
        $conn->connect_error
    );
}

?>