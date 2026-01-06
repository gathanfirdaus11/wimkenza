<?php

session_start();
$_SESSION['menu']="";
include "../includes/header.php";
session_destroy();
header("location:".base_url."");

