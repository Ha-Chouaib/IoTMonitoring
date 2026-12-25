<?php


$conn = mysqli_connect($host,$dbUser,$dbPassword,$dbName);

if( !$conn) die("connection failed: ". mysqli_connect_error());
