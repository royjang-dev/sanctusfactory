<?php
$sub_menu = "100280";
include_once('./_common.php');

$sql = " UPDATE g5_config SET cf_theme_number = ".$_GET['no']." ";
sql_query( $sql );

alert('적용하였습니다.', './theme.php');
?>
