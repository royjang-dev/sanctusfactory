<?php
include_once("./_common.php");

$id		= $_POST["id"];
$v			= $_POST["v"];
$table	= $_POST["table"];

$update_sql = "UPDATE g5_write_".$table." SET wr_ismain = ".$v." WHERE wr_id = ".$id;
sql_query( $update_sql );
?>