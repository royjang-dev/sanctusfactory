<?php
$sub_menu = '100330';
include_once('./_common.php');

$name1 = isset($_POST['name1']) ? strip_tags(clean_xss_attributes($_POST['name1'])) : '';
$name2 = isset($_POST['name2']) ? strip_tags(clean_xss_attributes($_POST['name2'])) : '';

if( $name1 ){
	sql_query("UPDATE g5_name SET pre = '".$name1."' where id = 1 ");
}

if( $name2 ){
	sql_query("UPDATE g5_name SET pre = '".$name2."' where id = 2 ");
}

goto_url("./name_setting.php");