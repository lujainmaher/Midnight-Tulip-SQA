<?php

$conn = oci_connect("system", "", "localhost/XE");

if(!$conn){
    die("DB Connection Failed");
}

?>
