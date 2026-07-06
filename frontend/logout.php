<?php
include("../backend/config/config.php");
session_destroy();
header("location:login.php")
?>