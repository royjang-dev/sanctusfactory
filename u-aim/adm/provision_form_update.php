<?php
$sub_menu = '100001';
include_once('./_common.php');

check_admin_token();

$co_content = $_POST['co_content'];
$field = $_POST['field'];

$sql = " UPDATE  g5_content SET co_content='".$co_content."' WHERE co_id='".$field."' ";

sql_query($sql);

if( $field=='video_question_answe' ){ $field = 'video_question_answering'; }
if( $field=='video_moment_retriev' ){ $field = 'video_moment_retrieval'; }
if( $field=='distance_metric_lear' ){ $field = 'distance_metric_learning'; }
if( $field=='blind_source_separat' ){ $field = 'blind_source_separation'; }

goto_url("./".$field.".php");
?>
