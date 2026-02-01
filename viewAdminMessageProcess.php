<?php

session_start();

require "connection.php";

$adminmsg = $_POST["msg"];
$reciver = $_POST["select_user"];
$sender = $_SESSION["u"]["email"];

$d = new DateTime();
$tz = new DateTimeZone("Asia/Colombo");
$d->setTimezone($tz);
$date = $d->format("Y-m-d H:i:s");

Database::iud("INSERT INTO `chat` (`content`,`date_time`,`status`,`from`,`to`) VALUES
('".$adminmsg."','".$date."','0','".$sender."','".$reciver."')");

echo("success");

?>