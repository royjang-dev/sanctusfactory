<?php
$sub_menu = '100320';
include_once('./_common.php');

$url = $_POST['url'];
if( isset( $_POST['new_window'] ) && $_POST['new_window'] == 1 ){
	$new_window = 1;
}else{
	$new_window = 0;
}

$sql = "UPDATE intranet_setting SET url = '".$url."', new_window = ".$new_window." WHERE id = 1 ";
sql_query( $sql );

goto_url("./intranet_setting.php?w=u");